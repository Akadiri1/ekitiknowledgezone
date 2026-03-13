const https = require('https');
const http = require('http');
const fs = require('fs');

function download(url, dest) {
  return new Promise((resolve, reject) => {
    const proto = url.startsWith('https') ? https : http;
    proto.get(url, {headers: {'User-Agent': 'Mozilla/5.0'}}, (response) => {
      if (response.statusCode >= 300 && response.statusCode < 400 && response.headers.location) {
        download(response.headers.location, dest).then(resolve).catch(reject);
        return;
      }
      if (response.statusCode !== 200) {
        reject(new Error('Status: ' + response.statusCode));
        return;
      }
      const file = fs.createWriteStream(dest);
      response.pipe(file);
      file.on('finish', () => { file.close(); resolve(); });
    }).on('error', reject);
  });
}

download('https://sample-videos.com/video321/mp4/720/big_buck_bunny_720p_5mb.mp4', 'images/ekz-hero-video.mp4')
  .then(() => {
    const stats = fs.statSync('images/ekz-hero-video.mp4');
    console.log('Downloaded ekz-hero-video.mp4: ' + stats.size + ' bytes');
  })
  .catch(err => console.error('Error:', err.message));
