// Loads the Playground frame only when the visitor asks (security.b condition 6). No cookies, no storage.
document.getElementById('start').addEventListener('click', function () {
  var f = document.createElement('iframe');
  f.title = 'WordPress demo shop';
  f.src = this.dataset.src;
  f.setAttribute('sandbox', 'allow-scripts allow-same-origin allow-forms allow-popups allow-popups-to-escape-sandbox');
  f.setAttribute('referrerpolicy', 'no-referrer');
  this.replaceWith(f);
});
