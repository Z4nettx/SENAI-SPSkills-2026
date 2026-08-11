const buttons = document.querySelectorAll('button');
let audioPlaying = false;
console.log(audioPlaying);

buttons.forEach(button => {
    button.addEventListener('click', async (e) => {
        console.log(audioPlaying);
        if (audioPlaying) {
            console.log('existe audio');
            ctxAudio.pause();
            audioPlaying = false;
        }
        let idMusic = Number(e.target.dataset.music);
        const resp = await fetch('data.json');
        const data = await resp.json();
        data.forEach(music => {
            if (music.id === idMusic) {
                ctxAudio = new Audio(music.file);
                if(ctxAudio.play()) {
                    audioPlaying = true;
                }
                
            }
        });


    });
});

