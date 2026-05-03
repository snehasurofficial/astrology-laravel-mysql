const bootstrap = window.liveClassRoom;

if (bootstrap) {
  const sdkUrl = bootstrap.sdkUrl;

  const state = {
    meeting: null,
    participants: new Map(),
    micEnabled: false,
    webcamEnabled: false,
  };

  const $ = (id) => document.getElementById(id);
  const stage = $('participantStage');
  const statusBadge = $('meetingStatus');
  const errorBox = $('meetingError');
  const leaveButton = $('leaveMeeting');
  const endButton = $('endMeeting');
  const micButton = $('toggleMic');
  const webcamButton = $('toggleWebcam');
  const participantCount = $('participantCount');
  const emptyState = $('roomEmptyState');

  const setError = (message) => {
    if (!errorBox) return;
    errorBox.textContent = message;
    errorBox.classList.remove('d-none');
  };

  const clearError = () => {
    if (!errorBox) return;
    errorBox.textContent = '';
    errorBox.classList.add('d-none');
  };

  const setStatus = (message, tone = 'secondary') => {
    if (!statusBadge) return;
    statusBadge.className = `badge bg-${tone}`;
    statusBadge.textContent = message;
  };

  const updateParticipantMeta = () => {
    const count = state.participants.size;
    if (participantCount) {
      participantCount.textContent = String(count);
    }

    if (emptyState) {
      emptyState.classList.toggle('d-none', count > 0);
    }
  };

  const updateControlState = () => {
    if (micButton) {
      micButton.classList.toggle('btn-danger', state.micEnabled);
      micButton.classList.toggle('btn-light', !state.micEnabled);
      micButton.textContent = state.micEnabled ? 'Mute Mic' : 'Unmute Mic';
    }

    if (webcamButton) {
      webcamButton.classList.toggle('btn-danger', state.webcamEnabled);
      webcamButton.classList.toggle('btn-light', !state.webcamEnabled);
      webcamButton.textContent = state.webcamEnabled ? 'Stop Camera' : 'Start Camera';
    }
  };

  const loadSdk = () => new Promise((resolve, reject) => {
    if (window.VideoSDK) {
      resolve(window.VideoSDK);
      return;
    }

    const existingScript = document.querySelector(`script[src="${sdkUrl}"]`);
    if (existingScript) {
      existingScript.addEventListener('load', () => resolve(window.VideoSDK), { once: true });
      existingScript.addEventListener('error', () => reject(new Error('Unable to load VideoSDK client.')), { once: true });
      return;
    }

    const script = document.createElement('script');
    script.src = sdkUrl;
    script.async = true;
    script.onload = () => resolve(window.VideoSDK);
    script.onerror = () => reject(new Error('Unable to load VideoSDK client.'));
    document.head.appendChild(script);
  });

  const createParticipantCard = (participant, isLocal = false) => {
    const card = document.createElement('section');
    card.className = `live-class-tile${isLocal ? ' is-local' : ''}`;
    card.dataset.participantId = participant.id;

    const media = document.createElement('div');
    media.className = 'live-class-media';

    const placeholder = document.createElement('div');
    placeholder.className = 'live-class-placeholder';
    placeholder.innerHTML = `<span>${(participant.displayName || participant.id || 'Guest').charAt(0).toUpperCase()}</span>`;

    const footer = document.createElement('div');
    footer.className = 'live-class-footer';
    footer.innerHTML = `
      <div>
        <strong>${participant.displayName || participant.id || 'Guest'}</strong>
        <small>${isLocal ? 'You' : 'Participant'}</small>
      </div>
      <div class="live-class-indicators">
        <span class="badge bg-dark-subtle text-dark" data-kind="audio">Mic Off</span>
        <span class="badge bg-dark-subtle text-dark" data-kind="video">Camera Off</span>
      </div>
    `;

    card.append(media, placeholder, footer);
    return card;
  };

  const getOrCreateParticipantCard = (participant, isLocal = false) => {
    let card = state.participants.get(participant.id);

    if (!card) {
      card = createParticipantCard(participant, isLocal);
      state.participants.set(participant.id, card);
      stage?.appendChild(card);
      updateParticipantMeta();
    }

    return card;
  };

  const setIndicator = (card, kind, enabled) => {
    const indicator = card.querySelector(`[data-kind="${kind}"]`);
    if (!indicator) return;

    indicator.className = enabled
      ? 'badge bg-success-subtle text-success'
      : 'badge bg-dark-subtle text-dark';
    indicator.textContent = kind === 'audio'
      ? (enabled ? 'Mic On' : 'Mic Off')
      : (enabled ? 'Camera On' : 'Camera Off');
  };

  const attachTrack = (participant, stream, isLocal = false) => {
    const card = getOrCreateParticipantCard(participant, isLocal);
    const media = card.querySelector('.live-class-media');
    const placeholder = card.querySelector('.live-class-placeholder');
    const kind = stream.kind === 'video' ? 'video' : 'audio';

    let element = card.querySelector(`[data-track-kind="${kind}"]`);

    if (!element) {
      element = document.createElement(kind === 'video' ? 'video' : 'audio');
      element.dataset.trackKind = kind;
      element.autoplay = true;
      element.playsInline = true;
      if (isLocal && kind === 'video') {
        element.muted = true;
      }
      media.appendChild(element);
    }

    const mediaStream = new MediaStream();
    mediaStream.addTrack(stream.track);
    element.srcObject = mediaStream;

    if (kind === 'video') {
      placeholder?.classList.add('d-none');
    }

    setIndicator(card, kind === 'video' ? 'video' : 'audio', true);
  };

  const detachTrack = (participant, stream) => {
    const card = state.participants.get(participant.id);
    if (!card) return;

    const kind = stream.kind === 'video' ? 'video' : 'audio';
    const element = card.querySelector(`[data-track-kind="${kind}"]`);
    if (element) {
      element.srcObject = null;
      element.remove();
    }

    if (kind === 'video') {
      card.querySelector('.live-class-placeholder')?.classList.remove('d-none');
    }

    setIndicator(card, kind === 'video' ? 'video' : 'audio', false);
  };

  const bindParticipant = (participant, isLocal = false) => {
    getOrCreateParticipantCard(participant, isLocal);

    participant.on('stream-enabled', (stream) => {
      attachTrack(participant, stream, isLocal);
      if (isLocal && stream.kind === 'audio') state.micEnabled = true;
      if (isLocal && stream.kind === 'video') state.webcamEnabled = true;
      updateControlState();
    });

    participant.on('stream-disabled', (stream) => {
      detachTrack(participant, stream);
      if (isLocal && stream.kind === 'audio') state.micEnabled = false;
      if (isLocal && stream.kind === 'video') state.webcamEnabled = false;
      updateControlState();
    });
  };

  const removeParticipant = (participantId) => {
    const card = state.participants.get(participantId);
    if (!card) return;

    card.remove();
    state.participants.delete(participantId);
    updateParticipantMeta();
  };

  const endMeetingForEveryone = async () => {
    if (!bootstrap.endUrl || bootstrap.role !== 'host') {
      return;
    }

    endButton?.setAttribute('disabled', 'disabled');
    clearError();

    try {
      const response = await fetch(bootstrap.endUrl, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': bootstrap.csrfToken,
        },
        body: JSON.stringify({}),
      });

      const payload = await response.json();

      if (!response.ok || !payload.success) {
        throw new Error(payload.message || 'Unable to end meeting.');
      }

      state.meeting?.leave();
      window.location.href = payload.redirect_url || bootstrap.hostExitUrl || bootstrap.exitUrl;
    } catch (error) {
      setError(error.message || 'Unable to end meeting.');
      endButton?.removeAttribute('disabled');
    }
  };

  const initializeMeeting = async () => {
    clearError();
    setStatus('Connecting...', 'warning');

    try {
      await loadSdk();

      if (!window.VideoSDK) {
        throw new Error('VideoSDK client failed to load.');
      }

      window.VideoSDK.config(bootstrap.token);

      state.meeting = window.VideoSDK.initMeeting({
        meetingId: bootstrap.meetingId,
        name: bootstrap.userName,
        micEnabled: false,
        webcamEnabled: false,
      });

      bindParticipant(state.meeting.localParticipant, true);

      state.meeting.on('meeting-joined', () => {
        setStatus('Live', 'success');
        if (state.meeting.participants && typeof state.meeting.participants.forEach === 'function') {
          state.meeting.participants.forEach((participant) => bindParticipant(participant));
        }
      });

      state.meeting.on('meeting-left', () => {
        setStatus('Disconnected', 'secondary');
        updateParticipantMeta();
      });

      state.meeting.on('participant-joined', (participant) => {
        bindParticipant(participant);
      });

      state.meeting.on('participant-left', (participant) => {
        removeParticipant(participant.id);
      });

      state.meeting.join();
    } catch (error) {
      setStatus('Error', 'danger');
      setError(error.message || 'Unable to initialize the meeting room.');
    }
  };

  leaveButton?.addEventListener('click', () => {
    state.meeting?.leave();
    window.location.href = bootstrap.exitUrl;
  });

  endButton?.addEventListener('click', endMeetingForEveryone);

  micButton?.addEventListener('click', () => {
    if (!state.meeting) return;
    if (state.micEnabled) {
      state.meeting.muteMic();
    } else {
      state.meeting.unmuteMic();
    }
  });

  webcamButton?.addEventListener('click', () => {
    if (!state.meeting) return;
    if (state.webcamEnabled) {
      state.meeting.disableWebcam();
    } else {
      state.meeting.enableWebcam();
    }
  });

  updateControlState();
  updateParticipantMeta();
  initializeMeeting();
}
