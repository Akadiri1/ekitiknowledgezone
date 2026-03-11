const fs = require('fs');

fs.readFile('images/modern-tech-video.mp4', 'utf8', (err, data) => {
  if (err) throw err;
  console.log(data);
});
