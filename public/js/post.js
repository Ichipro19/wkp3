// カート送信
function doPostCart(fmobj){
	if (!fmobj.querySelector('input[name="_token"]')) {
		var metaToken = document.querySelector('meta[name="csrf-token"]');
		if (metaToken) {
			var tokenInput = document.createElement('input');
			tokenInput.type = 'hidden';
			tokenInput.name = '_token';
			tokenInput.value = metaToken.getAttribute('content');
			fmobj.appendChild(tokenInput);
		}
	}
	fmobj.action = "/cart/add";
	fmobj.method = "post";
	fmobj.submit();
}
