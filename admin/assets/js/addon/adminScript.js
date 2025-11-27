function searchList3(elm){
  var search_key = elm.value.toLowerCase();
  var lists = document.getElementsByClassName('res_lists');
  
  for(var i=0;i<lists.length;i++){
      var title1 = lists[i].getElementsByClassName('title1')[0].innerHTML.toLowerCase();
      var title2 = lists[i].getElementsByClassName('title2')[0].innerHTML.toLowerCase();
      
      if(title1.includes(search_key) || title2.includes(search_key)){
          lists[i].style.display="table-row";
      }
      else{
          lists[i].style.display="none";
      }
  }
}

function showDeleteConfirm(elm){
  var deleteboxes = document.getElementsByClassName('delete-popup');
  for (var i = 0; i < deleteboxes.length; i++) {
      deleteboxes[i].style.display = "none";
    }
  var show_element = elm.parentElement.getElementsByClassName('delete-popup')[0];
  show_element.style.display="block";
}

function hideDeleteConfirm(elm){
  var hide_element = elm.parentElement;
  hide_element.style.display="none";
}

function sortList(elm){
  var key = elm.value.toLowerCase();
  var lists = document.getElementsByClassName('res_lists');
  
  for(var i=0;i<lists.length;i++){
      var status = lists[i].getElementsByClassName('status')[0].innerHTML.toLowerCase();
      if(key == "all"){
          lists[i].style.display="table-row";
      }
      else if(status == key){
          lists[i].style.display="table-row";
      }
      else{
          lists[i].style.display="none";
      }
  }
}

function verify(elm){
  var verifyForm = elm.getElementsByTagName('form')[0];
  verifyForm.submit();
}

function unverify(elm){
  var unverifyForm = elm.getElementsByTagName('form')[0];
  unverifyForm.submit();
} 

function inactive(elm){
  var inactivateForm = elm.parentElement.getElementsByTagName('form')[0];
  inactivateForm.submit();
}

function active(elm){
  var activateForm = elm.parentElement.getElementsByTagName('form')[0];
  activateForm.submit();
}

function searchList2(elm){
  var search_key = elm.value.toLowerCase();
  var lists = document.getElementsByClassName('res_lists');
  
  for(var i=0;i<lists.length;i++){
      var title = lists[i].getElementsByClassName('title')[0].innerHTML.toLowerCase();

      if(title.includes(search_key)){
          lists[i].style.display="table-row";
      }
      else{
          lists[i].style.display="none";
      }
  }
}

function searchList(elm){
  var search_key = elm.value.toLowerCase();
  var lists = document.getElementsByClassName('res_lists');
  
  for(var i=0;i<lists.length;i++){
      var name = lists[i].getElementsByClassName('name')[0].innerHTML.toLowerCase();
      var email = lists[i].getElementsByClassName('email')[0].innerHTML.toLowerCase();
      
      if(name.includes(search_key) || email.includes(search_key)){
          lists[i].style.display="table-row";
      }
      else{
          lists[i].style.display="none";
      }
  }
}

