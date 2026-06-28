window.addEventListener('DOMContentLoaded', () => {
    const snapToken = document.querySelector('meta[name="snap-token"]')?.content;
    const tryOpenSnap = () => {
        const snap = window.snap || window.midtransSnap;
        if (snapToken && snap && typeof snap.pay === 'function') {
            snap.pay(snapToken, {
                onSuccess: function(result){
                    window.location.href = window.location.href;
                },
                onPending: function(result){
                    window.location.href = window.location.href;
                },
                onError: function(result){
                    console.error('Midtrans error', result);
                },
                onClose: function(){
                    console.log('Midtrans closed');
                }
            });
            return true;
        }
        return false;
    };

    if (!tryOpenSnap()) {
        const interval = setInterval(() => {
            if (tryOpenSnap()) {
                clearInterval(interval);
            }
        }, 100);

        setTimeout(() => clearInterval(interval), 5000);
    }
});
