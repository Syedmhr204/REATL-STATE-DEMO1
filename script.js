const signIn = document.getElementById('signIn');
const signUp = document.getElementById('signup');
function show(register) { signUp.hidden = !register; signIn.hidden = register; }
document.getElementById('signUpButton').addEventListener('click', () => show(true));
document.getElementById('signInButton').addEventListener('click', () => show(false));
