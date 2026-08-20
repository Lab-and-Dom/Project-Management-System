export default function RenderJsonPractice() {
  return (
    <div>
      <span style={{ 'color': 'white' }}>This is test text, not code.</span>
    </div>
  );
}

const user = {
  name: 'John',
  username: 'John123',
  age: 30
}

const json = JSON.stringify(user);

console.log(json);

const userAgain = JSON.parse(json);

console.log(userAgain);
console.log(userAgain.name);

fetch('http://localhost:8000/test-json.php', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json'
  },
  body: JSON.stringify({
    name: 'John'
  })
})
  .then(
    response => response.text())
  .then(result => {
    console.log(result);
  })