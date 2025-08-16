// Initialize Summernote if present (used in admin forms)
document.addEventListener('DOMContentLoaded', function(){
  if (window.jQuery && document.querySelector('.summernote')) {
    $('.summernote').summernote({ height: 220 });
  }
});
