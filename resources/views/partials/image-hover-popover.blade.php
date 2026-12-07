<style>
  #avatarHoverPopover {
    transform-origin: bottom center;
    opacity: 0;
    transform: translate(-50%, -100%) scale(0.85) translateY(6px);
    transition: opacity 180ms ease, transform 220ms cubic-bezier(0.34, 1.56, 0.64, 1);
    visibility: hidden;
  }

  #avatarHoverPopover.is-visible {
    opacity: 1;
    transform: translate(-50%, -100%) scale(1) translateY(0);
    visibility: visible;
  }

  #avatarHoverPopover.is-flipped {
    transform-origin: top center;
    transform: translate(-50%, 0) scale(0.85) translateY(-6px);
  }

  #avatarHoverPopover.is-flipped.is-visible {
    transform: translate(-50%, 0) scale(1) translateY(0);
  }
</style>

<div id="avatarHoverPopover"
     class="fixed z-[9999] pointer-events-none rounded-2xl border-2 border-[#3ecf8e] bg-white p-1.5 shadow-2xl">
  <img id="avatarHoverPopoverImg" src="" alt="" class="w-36 h-36 rounded-xl object-cover bg-[#fafafa]" />
  <div id="avatarHoverPinArrow"
       class="absolute left-1/2 -bottom-2 -translate-x-1/2 w-3.5 h-3.5 bg-white border-r-2 border-b-2 border-[#3ecf8e] rotate-45"></div>
</div>

<script>
  (function () {
    const popover = document.getElementById('avatarHoverPopover');
    const popoverImg = document.getElementById('avatarHoverPopoverImg');
    const pinArrow = document.getElementById('avatarHoverPinArrow');
    if (!popover || !popoverImg || !pinArrow) return;

    let activeImg = null;

    function positionAboveImage(img) {
      const rect = img.getBoundingClientRect();
      const centerX = rect.left + rect.width / 2;
      const popoverHeight = 166;
      const halfWidth = 82;

      const clampedX = Math.max(halfWidth + 8, Math.min(window.innerWidth - halfWidth - 8, centerX));
      const showBelow = rect.top < popoverHeight + 16;

      if (showBelow) {
        popover.classList.add('is-flipped');
        popover.style.left = clampedX + 'px';
        popover.style.top = (rect.bottom + 12) + 'px';
        pinArrow.className = 'absolute left-1/2 -top-2 -translate-x-1/2 w-3.5 h-3.5 bg-white border-l-2 border-t-2 border-[#3ecf8e] rotate-45';
      } else {
        popover.classList.remove('is-flipped');
        popover.style.left = clampedX + 'px';
        popover.style.top = (rect.top - 12) + 'px';
        pinArrow.className = 'absolute left-1/2 -bottom-2 -translate-x-1/2 w-3.5 h-3.5 bg-white border-r-2 border-b-2 border-[#3ecf8e] rotate-45';
      }
    }

    document.addEventListener('mouseover', function (e) {
      const img = e.target.closest('img.rounded-full, img[data-hover-preview]');
      if (!img || !img.src) return;
      activeImg = img;
      popoverImg.src = img.src;
      popoverImg.alt = img.alt || '';
      positionAboveImage(img);
      requestAnimationFrame(() => {
        if (activeImg === img) {
          popover.classList.add('is-visible');
        }
      });
    });

    document.addEventListener('mouseout', function (e) {
      if (!activeImg) return;
      const related = e.relatedTarget;
      if (!related || !activeImg.contains(related)) {
        activeImg = null;
        popover.classList.remove('is-visible');
      }
    });
  })();
</script>
