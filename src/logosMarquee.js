/**
 * Marquesina de logos: distancia en px de la primera lista (evita fallos de
 * translateX(-50%) en Safari/WebKit con flex + max-content).
 */
function measureTrack(track) {
  const firstList = track.querySelector('.logos__list')
  if (!firstList) return
  const w = firstList.getBoundingClientRect().width
  if (!w || !Number.isFinite(w)) return
  track.style.setProperty('--logos-marquee-end', `-${w}px`)
}

function initLogosMarquee(root = document) {
  const tracks = root.querySelectorAll('.logos__track')
  if (!tracks.length) return

  const runAll = () => {
    tracks.forEach(measureTrack)
  }

  runAll()

  let resizeTimer
  const onResize = () => {
    clearTimeout(resizeTimer)
    resizeTimer = setTimeout(runAll, 80)
  }
  window.addEventListener('resize', onResize)

  tracks.forEach((track) => {
    const firstList = track.querySelector('.logos__list')
    if (firstList && typeof ResizeObserver !== 'undefined') {
      const ro = new ResizeObserver(runAll)
      ro.observe(firstList)
    }
    track.querySelectorAll('img').forEach((img) => {
      img.addEventListener('load', runAll)
    })
  })

  if (document.fonts && document.fonts.ready) {
    document.fonts.ready.then(runAll).catch(() => {})
  }

  requestAnimationFrame(() => {
    requestAnimationFrame(runAll)
  })
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', () => initLogosMarquee())
} else {
  initLogosMarquee()
}
