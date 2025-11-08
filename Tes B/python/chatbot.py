import sys
import requests
import json

# Ambil input dari Laravel (argumen CLI)
if len(sys.argv) < 2:
    print("No message provided")
    sys.exit(1)

user_input = sys.argv[1]

# Kirim ke Ollama (pastikan ollama sudah jalan: ollama serve)
response = requests.post(
    "http://localhost:11434/api/generate",
    json={
        "model": "llama3",   # ganti kalau kamu pakai model lain
        "prompt": user_input
    },
    stream=True
)

reply = ""
for line in response.iter_lines():
    if line:
        obj = json.loads(line.decode("utf-8"))
        reply += obj.get("response", "")

# Print hasil supaya Laravel bisa tangkap
print(reply.strip())
