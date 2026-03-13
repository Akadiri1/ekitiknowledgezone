import urllib.request
req = urllib.request.Request(
    'https://assets.mixkit.co/videos/preview/mixkit-software-developer-working-on-code-41738-large.mp4', 
    headers={'User-Agent': 'Mozilla/5.0'}
)
with urllib.request.urlopen(req) as response, open('images/modern-tech-video.mp4', 'wb') as out_file:
    data = response.read()
    out_file.write(data)
