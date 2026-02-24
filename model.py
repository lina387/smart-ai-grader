from google import genai

client = genai.Client(api_key='AIzaSyD5dOJPNK2lzgaxrvabLf_dk1aqLR23ACI')

response = client.models.generate_content(
    model="gemini-3-flash-preview",
    contents="my project is based on php as backened programming so can i do it better please",
)

print(response.text)

with open("model.txt", "a") as f:
  f.write(response.text)

#open and read the file after the appending:
with open("model.txt") as f:
  print(f.read())