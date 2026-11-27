// Handmade Crafts Marketplace - frontend interactivity (vanilla JavaScript)
document.addEventListener('DOMContentLoaded',()=>{
 // 1. Auto-dismiss flash messages
 const f=document.querySelector('.flash');if(f)setTimeout(()=>{f.style.transition='opacity .6s';f.style.opacity=0;setTimeout(()=>f.remove(),600)},4500);
 // 2. Confirm before destructive actions (any red button)
 document.querySelectorAll('form button.red').forEach(b=>b.addEventListener('click',e=>{if(!confirm('Are you sure you want to continue?'))e.preventDefault()}));
 // 3. Show/hide password toggle
 document.querySelectorAll('input[type=password]').forEach(p=>{const t=document.createElement('small');t.textContent='👁 Show password';t.style.cursor='pointer';t.style.display='block';t.style.marginBottom='10px';t.onclick=()=>{const s=p.type==='password';p.type=s?'text':'password';t.textContent=s?'🙈 Hide password':'👁 Show password'};p.after(t)});
 // 4. Client-side validation on registration (server re-validates)
 const reg=document.querySelector('form select[name=role]');
 if(reg){const form=reg.closest('form');form.addEventListener('submit',e=>{const v=n=>form.querySelector('[name='+n+']').value.trim();let m='';
  if(v('name').length<2)m='Please enter your full name.';else if(!/^\S+@\S+\.\S+$/.test(v('email')))m='Please enter a valid email.';
  else if(v('password').length<8)m='Password must be at least 8 characters.';else if(!/^[0-9+ -]{7,15}$/.test(v('phone')))m='Enter a valid phone number.';
  else if(v('role')==='Artisan'&&(!v('biz')||!v('craft')))m='Business name and craft type are required for artisans.';
  if(m){e.preventDefault();alert(m)}})}
 // 5. Filter bar: auto-apply when a dropdown changes; debounce text search
 const fl=document.querySelector('form.filters');
 if(fl){fl.querySelectorAll('select').forEach(s=>s.addEventListener('change',()=>fl.submit()));
  const si=fl.querySelector('input[name=s]');let t;if(si){si.addEventListener('input',()=>{clearTimeout(t);t=setTimeout(()=>fl.submit(),900)});if(si.value){si.focus();si.setSelectionRange(si.value.length,si.value.length)}}}
 // 6. Cart: live total preview when quantities are edited
 document.querySelectorAll('td input[name=qty]').forEach(i=>i.addEventListener('input',()=>{i.style.outline='2px solid #9c4a1a'}));
 // 7. Prevent double submit on checkout / order forms
 document.querySelectorAll('form').forEach(fm=>fm.addEventListener('submit',()=>{const b=fm.querySelector('button:not(.sm)');if(b&&!fm.dataset.sent){fm.dataset.sent=1;setTimeout(()=>b.disabled=true,10)}}));
 // 8. Smooth fade-in for cards
 if('IntersectionObserver' in window){const io=new IntersectionObserver(es=>es.forEach(x=>{if(x.isIntersecting){x.target.style.opacity=1;x.target.style.transform='none';io.unobserve(x.target)}}));
  document.querySelectorAll('.card').forEach(c=>{c.style.opacity=0;c.style.transform='translateY(14px)';c.style.transition='opacity .5s,transform .5s';io.observe(c)})}
});
