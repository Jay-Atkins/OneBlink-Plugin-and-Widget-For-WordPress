
(function(){
  document.addEventListener('input', function(e){
    var t=e.target;
    if(t.matches('.oneblink-admin-color[data-sync-target]')){
      var other=document.querySelector(t.getAttribute('data-sync-target'));
      if(other){ other.value=t.value; }
    }
    if(t.matches('.oneblink-admin-color-text')){
      var picker=document.querySelector(t.getAttribute('data-sync-target'));
      if(picker && /^#([0-9a-f]{3}|[0-9a-f]{6})$/i.test(t.value)){ picker.value=t.value; }
    }
  });
})();
