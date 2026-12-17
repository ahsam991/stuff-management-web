document.addEventListener('DOMContentLoaded',function(){
 var b=document.getElementById('menuBtn'),s=document.getElementById('sidebar'),c=document.getElementById('menuClose');
 if(b&&s){b.addEventListener('click',function(){s.classList.add('open');});
  if(c)c.addEventListener('click',function(){s.classList.remove('open');});
  document.addEventListener('click',function(e){if(window.innerWidth<900&&s.classList.contains('open')&&!s.contains(e.target)&&e.target!==b)s.classList.remove('open');});}
 // Live elapsed timer on attendance card
 var timer=document.querySelector('[data-timer-since]'),elapsed=document.getElementById('attElapsed');
 if(timer&&elapsed){var since=new Date(timer.getAttribute('data-timer-since').replace(' ','T')).getTime();
  var tick=function(){var mins=Math.max(0,Math.floor((Date.now()-since)/60000));elapsed.textContent=Math.floor(mins/60)+'h '+String(mins%60).padStart(2,'0')+'m';};
  tick();setInterval(tick,20000);}
 // Geolocation: check distance + fill hidden fields before clock in/out
 var panel=document.getElementById('locationPanel'),result=document.getElementById('locationResult');
 function hav(lat1,lng1,lat2,lng2){var r=6371000,dLa=(lat2-lat1)*Math.PI/180,dLn=(lng2-lng1)*Math.PI/180;
  var a=Math.sin(dLa/2)*Math.sin(dLa/2)+Math.cos(lat1*Math.PI/180)*Math.cos(lat2*Math.PI/180)*Math.sin(dLn/2)*Math.sin(dLn/2);
  return Math.round(2*r*Math.asin(Math.min(1,Math.sqrt(a))));}
 function getLocation(cb){
  if(!navigator.geolocation){if(result)result.textContent='Location is not available on this device/browser.';cb(false);return;}
  if(result)result.textContent='Checking your location…';
  navigator.geolocation.getCurrentPosition(function(pos){
   var lat=pos.coords.latitude,lng=pos.coords.longitude,acc=Math.round(pos.coords.accuracy||0);
   var la=document.getElementById('gpsLat'),ln=document.getElementById('gpsLng'),ac=document.getElementById('gpsAcc');
   if(la)la.value=lat; if(ln)ln.value=lng; if(ac)ac.value=acc;
   if(panel&&result){var d=hav(lat,lng,parseFloat(panel.dataset.branchLat),parseFloat(panel.dataset.branchLng)),rad=parseInt(panel.dataset.radius,10);
    result.innerHTML=d<=rad?'<span class="inside">✓ Inside — '+d+' m from branch</span> (GPS ±'+acc+' m)'
                            :'<span class="outside">✕ Outside — '+d+' m from branch</span> (allowed '+rad+' m, GPS ±'+acc+' m)';}
   cb(true);
  },function(err){
   if(result)result.textContent=err.code===1?'Location permission denied. Allow location for this site, then try again. (GPS needs HTTPS.)':'Could not get your location. Move near a window/outside and try again.';
   cb(false);
  },{enableHighAccuracy:true,timeout:15000,maximumAge:30000});
 }
 var checkBtn=document.getElementById('checkLocationBtn');
 if(checkBtn)checkBtn.addEventListener('click',function(){getLocation(function(){});});
 var form=document.getElementById('clockForm');
 if(form){form.addEventListener('submit',function(e){
   var btn=e.submitter;
   if(btn&&btn.dataset.needsGps==='1'&&!document.getElementById('gpsLat').value){
    e.preventDefault();
    getLocation(function(ok){if(ok){var h=document.createElement('input');h.type='hidden';h.name='action';h.value=btn.value;form.appendChild(h);form.submit();}
     else if(result)result.textContent+=' Clock in/out needs your location at this branch.';});
   }});}
});

// Motion: count stat tiles up to their value on load. Skipped under reduced motion and for non-integer text.
(function(){
 if(window.matchMedia&&window.matchMedia('(prefers-reduced-motion: reduce)').matches)return;
 var nums=document.querySelectorAll('.stat strong');
 Array.prototype.forEach.call(nums,function(el){
  var raw=el.textContent.trim(),target=parseInt(raw.replace(/,/g,''),10);
  if(!/^[0-9][0-9,]*$/.test(raw)||isNaN(target)||target<=0)return;
  var start=null,dur=900;
  el.textContent='0';
  function step(ts){if(start===null)start=ts;var p=Math.min(1,(ts-start)/dur),e=1-Math.pow(1-p,3);
   el.textContent=Math.round(target*e).toLocaleString('en-GB');
   if(p<1)requestAnimationFrame(step);}
  requestAnimationFrame(step);
 });
})();
