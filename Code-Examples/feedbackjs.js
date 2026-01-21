// feedback.js - full solution for student exercise

// ------------ DOM selection ------------
const form = document.getElementById('feedbackForm');
const username = document.getElementById('username');
const password = document.getElementById('password');
const message = document.getElementById('message');
const charCounter = document.getElementById('charCounter');
const feedbackMessage = document.getElementById('feedbackMessage');
const greeting = document.getElementById('greeting');
const sendBtn = document.getElementById('sendBtn');
const genderRadios = document.getElementsByName('gender');

// ------------ Helpers ------------
function showMessage(text, type = 'error') {
  feedbackMessage.textContent = text;
  feedbackMessage.classList.remove('error', 'success');
  feedbackMessage.classList.add(type);
}

function clearMessage() {
  feedbackMessage.textContent = '';
  feedbackMessage.classList.remove('error', 'success');
}

// Read selected gender (returns value or null)
function getSelectedGender() {
  for (let i = 0; i < genderRadios.length; i++) {
    if (genderRadios[i].checked) return genderRadios[i].value;
  }
  return null;
}

function updateGreeting(genderValue, usernameText) {
  if (!genderValue) {
    greeting.textContent = '';
    return;
  }
  let prefix;
  if (genderValue === 'male') prefix = 'Welcome, Mr.';
  else if (genderValue === 'female') prefix = 'Welcome, Ms.';
  else prefix = 'Welcome,';
  const namePart = usernameText ? ` ${usernameText.trim()}` : '';
  greeting.textContent = `${prefix}${namePart}`;
}

// ------------ Event: live character counter ------------
message.addEventListener('input', () => {
  const len = message.value.length;
  const max = message.getAttribute('maxlength') || 500;
  charCounter.textContent = `${len} / ${max}`;
  // optional: change counter color when near limit
  if (len > max * 0.9) {
    charCounter.style.color = '#b02a37';
  } else {
    charCounter.style.color = '#666';
  }
});


// ------------ Events: focus / blur highlights ------------
const focusableFields = [username, password, message];
focusableFields.forEach(field => {
  field.addEventListener('focus', () => {
    field.classList.add('focus-highlight');
  });
  field.addEventListener('blur', () => {
    field.classList.remove('focus-highlight');
  });
});

// ------------ Event: gender change => update greeting ------------
for (let i = 0; i < genderRadios.length; i++) {
  genderRadios[i].addEventListener('change', () => {
    updateGreeting(getSelectedGender(), username.value);
  });
}

// Also update greeting live when username changes (so greeting shows name)
username.addEventListener('input', () => {
  updateGreeting(getSelectedGender(), username.value);
});

// ------------ Event: hover effect on button (JS) ------------
sendBtn.addEventListener('mouseover', () => {
  // slightly grow button
  sendBtn.style.transform = 'scale(1.03)';
});
sendBtn.addEventListener('mouseout', () => {
  sendBtn.style.transform = '';
});

// ------------ Validation helpers ------------
function validateForm() {
  const u = username.value.trim();
  const p = password.value;
  const m = message.value.trim();
  const gender = getSelectedGender();

  if (!u) return { ok: false, reason: 'Please enter your username.' };
  if (!p) return { ok: false, reason: 'Please enter your password.' };

  // password strength rule: at least 6 characters, prefer mix
  if (p.length < 6) return { ok: false, reason: 'Password must be at least 6 characters long.' };

  // you can add more checks (numbers, letters) if you want
  if (!m) return { ok: false, reason: 'Please write your feedback message.' };

  // optional: require gender selection
  if (!gender) return { ok: false, reason: 'Please select your gender.' };

  return { ok: true };
}

// ------------ Submit handler ------------
form.addEventListener('submit', function (e) {
  e.preventDefault(); // important: prevent page reload

  clearMessage();

  const validation = validateForm();
  if (!validation.ok) {
    showMessage(`⚠️ ${validation.reason}`, 'error');
    return;
  }

  // Collect values
  const payload = {
    username: username.value.trim(),
    password: password.value, // do NOT log in real app; only for demo
    gender: getSelectedGender(),
    message: message.value.trim(),
    timestamp: new Date().toISOString()
  };

  // For demo: log collected data to console (teacher: explain privacy)
  console.log('Feedback payload:', payload);

  // Show inline success message
  showMessage(`✅ Thank you for your feedback, ${payload.username}!`, 'success');

  // Clear form fields (optional) after short delay so student sees success
  setTimeout(() => {
    // clear feedback message after 3 seconds
    clearMessage();
  }, 3000);

  // clear inputs (optional: show that submission clears form)
  // Do this after briefly showing the success message (use small delay)
  setTimeout(() => {
    username.value = '';
    password.value = '';
    message.value = '';
    // uncheck gender radios
    for (let i = 0; i < genderRadios.length; i++) genderRadios[i].checked = false;
    // update UI pieces
    charCounter.textContent = `0 / ${message.getAttribute('maxlength') || 500}`;
    greeting.textContent = '';
  }, 700); // clear after 700ms
});
