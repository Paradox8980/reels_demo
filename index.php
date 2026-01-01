<?php
session_start();
define("ROOT_URL", (str_contains($_SERVER['HTTP_HOST'], "localhost") ? "http://localhost/PHP/product/reels/" : "https://".$_SERVER['HTTP_HOST']."/"));
?>
<!DOCTYPE html>
	<html lang="en">
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Reels</title>
	<meta name="description" content="Explore the Reels for seamless business operations." />
	<meta name="keywords" content="Reels"/>
	<!-- Favicon -->
	<link href="<?php echo ROOT_URL; ?>images/favicon/favicon.ico" rel="icon">
	<link rel="icon" href="<?php echo ROOT_URL; ?>images/favicon/favicon-32x32.png" sizes="32x32" type="image/png">
	<link rel="icon" href="<?php echo ROOT_URL; ?>images/favicon/favicon-16x16.png" sizes="16x16" type="image/png">
	<link rel="apple-touch-icon" href="<?php echo ROOT_URL; ?>images/favicon/apple-touch-icon.png">
	<link rel="icon" href="<?php echo ROOT_URL; ?>images/favicon/android-chrome-192x192.png" sizes="192x192" type="image/png">
	<link rel="icon" href="<?php echo ROOT_URL; ?>images/favicon/android-chrome-512x512.png" sizes="512x512" type="image/png">
		
	<link href="<?php echo ROOT_URL; ?>css/tailwind.min.css" rel="stylesheet">
	<link href="<?php echo ROOT_URL; ?>css/video-js.css" rel="stylesheet">
	<link href="<?php echo ROOT_URL; ?>css/style.css" rel="stylesheet">
</head>


<body class="bg-black">
	<div class="video-container max-w-md mx-auto" id="video-container"></div>
	<script src="<?php echo ROOT_URL; ?>js/video.min.js"></script>
	<script>
		document.addEventListener('DOMContentLoaded', () => {
			const videoContainer = document.querySelector('#video-container');
			let currentIndex = 0, isAnimating = false, hasScrolled = false;
			let videoCount = 0;
			const videoPool = [];
			const AccountNames = ["Scarlett", "Luna", "Aria", "Aurora", "Sienna", "Jade", "Raven", "Dakota", "Roxanne", "Savannah"];
			const accountCategories = ["Business", "Earn money", "Desire", "Invest", "Start new", "Passion", "Quick Money", "Home grown", "Self Made", "Bilioner"];
			

			function getRandomValue(min, max, unit) {
				let value = Math.floor(Math.random() * (max - min + 1)) + min;
				return value + unit;
			}
			
			function generateRandomLikesCommentsShares() {
				let likes = Math.random() < 0.5	? getRandomValue(3, 99, 'K') : getRandomValue(100, 999, 'K');
				let maxComments = parseInt(likes) * 0.9;
				let comments = getRandomValue(1, Math.min(maxComments, 999), 'K');
				let maxShares = parseInt(comments) * 0.8;
				let shares = getRandomValue(1, Math.min(maxShares, 999), 'K');
				return { likes, comments, shares };
			}
			
			let arr = ["c874cacf63ad77102dd19759e981eae2","cd7391af3df748f108152dfbb8fc126e","0b097cd17769892da7a40c1edd2d1b6c","549567f41c3191ad111930ce2dd0c528","986654ca258e4d87a1a5ac7cf10e1f88","92699500cf6a1511b6fc1b96da75a421","d1c108a6efa3cf228de5a9c62b46dd8f","9b5dcfd9c7b85e731eaa1077f08bb7d3","b424c57e4963597a66588cf48ab53939","759658be63baf261cf18c1afbc8c1a50"];
			arr.sort(() => Math.random() - 0.5);
			arr = arr.slice(0, 5); // Take only the first 5 after shuffling
			

			arr.forEach((i) => {
				const { likes, comments, shares } = generateRandomLikesCommentsShares();
				videoPool.push({
					id: i + 1,
					url: `https://customer-uj37jngzr90fc2ta.cloudflarestream.com/${i}/manifest/video.m3u8`,
					username: AccountNames[Math.floor(Math.random() * AccountNames.length)],
					likes: likes,
					comments: comments,
					shares: shares,
					category: accountCategories[Math.floor(Math.random() * accountCategories.length)]
				});
			});
			

			const observer = new IntersectionObserver((entries) => {
				entries.forEach(entry => {
					const player = videojs(entry.target.id);
					if (entry.isIntersecting) {
						player.play().catch(err => console.error(`Play error for ${entry.target.id}:`, err));
						player.muted(true);
					} else {
						player.pause();
					}
				});
			}, { threshold: 0.5, rootMargin: '0px' });
			

			function createVideoElement(videoData, isFirst = false) {
				const div = document.createElement('div');
				div.className = 'video-item relative';
				div.id = `video-item-${videoData.id}`;
				div.innerHTML = `
					<video id="video-${videoData.id}" class="video-js video-player" loop muted playsinline data-video-id="${videoData.id}"></video>
					<button class="pause-btn" id="pause-btn-${videoData.id}">Play</button>
					${isFirst ? `
					<div class="guide-overlay absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center text-white text-center p-4">
					<div>
					<p class="text-2xl font-bold mb-2">Welcome!</p>
					<p class="text-lg">Swipe up to explore</p>
					<svg class="w-8 h-8 mx-auto mt-4 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
					</svg>
					</div>
					</div>` : ''}
					<div class="absolute bottom-0 left-0 p-4 text-white">
					<p class="font-bold">@${videoData.username}</p>
					<p class="text-sm">${videoData.category}</p>
					</div>
					<div class="absolute bottom-0 right-0 p-4 text-white flex flex-col items-center space-y-4">
					<div class="flex flex-col items-center relative">
					<button class="like-btn action-btn" data-video-id="${videoData.id}">
					<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
					</svg>
					</button>
					<span class="like-count" data-video-id="${videoData.id}">${videoData.likes}</span>
					</div>
					<div class="flex flex-col items-center relative">
					<button class="comment-btn action-btn" data-video-id="${videoData.id}">
					<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
					</svg>
					</button>
					<span class="comment-count" data-video-id="${videoData.id}">${videoData.comments}</span>
					</div>
					<div class="flex flex-col items-center relative">
					<button class="share-btn action-btn" data-video-id="${videoData.id}">
					<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-1.684 3 3 0 00-5.367 1.684zm0 9.316a3 3 0 105.368 1.684 3 3 0 00-5.368-1.684z" />
					</svg>
					</button>
					<span class="share-count" data-video-id="${videoData.id}">${videoData.shares}</span>
					</div>
					</div>
				`;
				videoContainer.appendChild(div);
				const videoElement = div.querySelector(`#video-${videoData.id}`);
				const pauseBtn = div.querySelector(`#pause-btn-${videoData.id}`);
				const player = videojs(videoElement, {
					controls: false,
					preload: 'auto',
					fluid: true,
					autoplay: true,
					sources: [{
						src: videoData.url,
						type: 'application/x-mpegURL'
					}]
				});
				
				player.on('waiting', () => {});
				player.on('loadedmetadata', () => {
					pauseBtn.style.display = 'none';
					player.play().catch(err => console.error('Metadata play error:', err));
				});
				player.on('error', (e) => {
					console.error(`Error for video ${videoData.id}:`, e);
					pauseBtn.style.display = 'block';
					setTimeout(() => {
						player.src({ src: videoData.url, type: 'application/x-mpegURL' });
						player.load();
					}, 1000);
				});
				
				pauseBtn.addEventListener('click', () => {
					player.play().then(() => {
						pauseBtn.style.display = 'none';
					}).catch(err => console.error(`Manual play error for ${videoData.id}:`, err));
				});
				
				observer.observe(videoElement);
				return div;
			}

			function preloadVideos(index) {
				if (index >= videoPool.length) return;
				const nextIndex = (index + 1) % videoPool.length;
				const video = document.createElement('video');
				video.src = videoPool[nextIndex].url;
				video.preload = 'metadata';
				video.style.display = 'none';
				document.body.appendChild(video);
			}
			
			function loadInitialVideo() {
				const videoElement = createVideoElement(videoPool[0], true);
				videoElement.style.zIndex = '999';
				preloadVideos(0);
			}
			
			function slideToNext() {
				if (isAnimating) return;
				isAnimating = true;
				videoCount++;
				sessionStorage.setItem('count', videoCount);
				const nextIndex = (currentIndex + 1) % videoPool.length;
				const nextVideoElement = createVideoElement(videoPool[nextIndex]);

				const currentVideo = videoContainer.children[0];
				const currentVideoEl = currentVideo.querySelector('video');
				observer.unobserve(currentVideoEl);
				
				nextVideoElement.style.transform = 'translateY(100%)';
				nextVideoElement.style.transition = 'transform 0.3s ease';
				nextVideoElement.style.zIndex = '999';
				
				const currentPlayer = videojs(currentVideoEl.id);				
				requestAnimationFrame(() => {
					currentVideo.style.transform = 'translateY(-100%)';
					nextVideoElement.style.transform = 'translateY(0)';
				});
				
				setTimeout(() => {
					currentPlayer.dispose();
					videoContainer.removeChild(currentVideo);
					currentIndex = nextIndex;
					isAnimating = false;
					updateGuideOverlay();
					preloadVideos(nextIndex);
					const newPlayer = videojs(nextVideoElement.querySelector('video').id);
					newPlayer.play().catch(err => console.error('New video play error:', err));
				}, 300);
			}
			

			function slideToPrevious() {
				if (isAnimating || currentIndex === 0) return;
				isAnimating = true;
				videoCount++;
				sessionStorage.setItem('count', videoCount);
				const prevIndex = (currentIndex - 1 + videoPool.length) % videoPool.length;
				const prevVideoElement = createVideoElement(videoPool[prevIndex]);
				videoContainer.insertBefore(prevVideoElement, videoContainer.firstChild);
				
				const currentVideo = videoContainer.children[1];
				const currentVideoEl = currentVideo.querySelector('video');
				observer.unobserve(currentVideoEl);
				
				prevVideoElement.style.zIndex = '999';
				const currentPlayer = videojs(currentVideoEl.id);
				prevVideoElement.style.transition = 'transform 0.3s ease';
				currentVideo.style.transition = 'transform 0.3s ease';
				prevVideoElement.style.transform = 'translateY(-100%)';				
				requestAnimationFrame(() => {
					prevVideoElement.style.transform = 'translateY(0)';
					currentVideo.style.transform = 'translateY(100%)';
				});
				
				setTimeout(() => {
					currentPlayer.dispose();
					videoContainer.removeChild(currentVideo);
					currentIndex = prevIndex;
					isAnimating = false;
					updateGuideOverlay();
					preloadVideos(prevIndex);
					const newPlayer = videojs(prevVideoElement.querySelector('video').id);
					newPlayer.play().catch(err => console.error('New video play error:', err));
				}, 300);
			}
			
			function updateGuideOverlay() {
				const guideOverlay = document.querySelector('.guide-overlay');
				if (guideOverlay && !hasScrolled) {
					guideOverlay.classList.add('opacity-0');
					setTimeout(() => guideOverlay.remove(), 500);
				}
				hasScrolled = true;
			}
			
			let startY;
			videoContainer.addEventListener('touchstart', (e) => {
				startY = e.touches[0].clientY;
			}, { passive: true });
			videoContainer.addEventListener('touchmove', (e) => {
				const currentY = e.touches[0].clientY;
				const diff = startY - currentY;
				if (Math.abs(diff) > 10) {
					e.preventDefault();
				}
			}, { passive: false });
			videoContainer.addEventListener('touchend', (e) => {
				const endY = e.changedTouches[0].clientY;
				const diff = startY - endY;
				if (Math.abs(diff) > 50) {
					if (diff > 0) slideToNext();
					else if (diff < 0) slideToPrevious();
				}
			}, { passive: true });
			
			let scrollTimeout;
			videoContainer.addEventListener('wheel', (e) => {
				e.preventDefault();
				if (isAnimating) return;
				clearTimeout(scrollTimeout);
				scrollTimeout = setTimeout(() => {
					if (e.deltaY > 50) slideToNext();
					else if (e.deltaY < -50) slideToPrevious();
				}, 150);
			}, { passive: false });
			
			videoContainer.addEventListener('click', (e) => {
				const likeBtn = e.target.closest('.like-btn');
				const commentBtn = e.target.closest('.comment-btn');
				const shareBtn = e.target.closest('.share-btn');
				if (likeBtn) {
					const videoId = likeBtn.dataset.videoId;
					const svg = likeBtn.querySelector('svg');
					const likeCountSpan = videoContainer.querySelector(`.like-count[data-video-id="${videoId}"]`);
					if (svg.classList.contains('liked')) {
						svg.classList.remove('liked');
					} else {
						svg.classList.add('liked');
					}
				}
				if (commentBtn) {
					const videoId = commentBtn.dataset.videoId;
					const feedback = document.createElement('span');
					feedback.className = 'count-feedback';
					feedback.textContent = '+1';
					feedback.style.right = '20px';
					feedback.style.bottom = '60px';
					commentBtn.parentElement.appendChild(feedback);
					setTimeout(() => feedback.remove(), 1000);
				}
				if (shareBtn) {
					const videoId = shareBtn.dataset.videoId;
					const feedback = document.createElement('span');
					feedback.className = 'share-feedback';
					feedback.textContent = 'Shared!';
					feedback.style.right = '20px';
					feedback.style.bottom = '60px';
					shareBtn.parentElement.appendChild(feedback);
					setTimeout(() => feedback.remove(), 1500);
				}
			});

			loadInitialVideo();
			const guideOverlay = document.querySelector('.guide-overlay');
			if (guideOverlay) {
				setTimeout(() => {
					if (!hasScrolled) {
						guideOverlay.classList.add('opacity-0');
						setTimeout(() => guideOverlay.remove(), 500);
					}
				}, 3000);
			}
		});
	</script>
</body>
</html>