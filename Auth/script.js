document.querySelector("form").addEventListener("submit", (e) => {
  const password = document.querySelector("input[name='password']").value;
  if (password.length < 6) {
    alert("Le mot de passe doit contenir au moins 6 caractères !");
    e.preventDefault();
  }
});
