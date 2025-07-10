let recorder, audioStream;
let waveSurfer = WaveSurfer.create({
  container: '#waveform',
  waveColor: '#ccc',
  progressColor: '#0e9f6e',
  height: 60,
  responsive: true,
});

const startBtn = document.getElementById('startBtn');
const stopBtn = document.getElementById('stopBtn');
const audioPlayback = document.getElementById('audioPlayback');

startBtn.addEventListener('click', async () => {
  startBtn.disabled = true;
  stopBtn.disabled = false;
  audioPlayback.style.display = 'none';

  try {
    audioStream = await navigator.mediaDevices.getUserMedia({ audio: true });

    const mediaRecorder = new MediaRecorder(audioStream);
    let audioChunks = [];

    mediaRecorder.ondataavailable = e => audioChunks.push(e.data);
    mediaRecorder.onstop = async () => {
      const audioBlob = new Blob(audioChunks, { type: 'video/webm' });
      const file = new File([audioBlob], `voice-${Date.now()}.webm`, { type: 'video/webm' });

      const formData = new FormData();
      formData.append('action', 'save_audio');
      formData.append('audio', file);
      formData.append('nonce', window.voiceRecorder.nonce);

      const response = await fetch(window.voiceRecorder?.ajaxUrl, {
        method: 'POST',
        body: formData,
      });

      const result = await response.text();
      console.log(result);

      const audioURL = URL.createObjectURL(audioBlob);
      audioPlayback.src = audioURL;
      audioPlayback.style.display = 'block';

      // Load recorded blob into wavesurfer
      waveSurfer.load(audioURL);

      startBtn.disabled = false;
    };

    mediaRecorder.start();
    recorder = mediaRecorder;
  } catch (err) {
    alert('Could not start recording: ' + err.message);
    startBtn.disabled = false;
    stopBtn.disabled = true;
  }
});

stopBtn.addEventListener('click', () => {
  stopBtn.disabled = true;
  recorder.stop();
  audioStream.getTracks().forEach(track => track.stop());
});
