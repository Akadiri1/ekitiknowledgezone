const https = require('https');
const fs = require('fs');

const file = fs.createWriteStream('images/modern-tech-video.mp4');
const options = {
  headers: {
    'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
    'Accept': '*/*, video/mp4',
    'Referer': 'https://mixkit.co/'
  }
};
https.get('https://assets.mixkit.co/videos/preview/mixkit-circuit-board-with-connections-macro-video-4150-large.mp4', options, function(response) {
  response.pipe(file);
});
