<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="relative pt-24 pb-28 md:pt-0 md:pb-0 md:h-screen overflow-hidden flex flex-col items-center justify-center min-h-[80vh]">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative flex flex-col items-center h-full justify-center">
        
        <!-- Layer 1: Background Text -->
        <div class="absolute inset-0 flex items-center justify-center z-0 select-none pointer-events-none">
            <div class="w-full text-center slide-up" style="animation-delay: 0.1s; margin-top: -6vh;">
                <h1 class="text-[11vw] md:text-[8vw] lg:text-[7.5vw] font-bold leading-none text-[#5776E5] opacity-100 whitespace-nowrap">
                    Hi, i am GOPI
                </h1>
            </div>
        </div>

        <!-- Layer 2: Avatar -->
        <div class="relative z-10 mt-10 md:mt-0 slide-up flex items-center justify-center h-full pointer-events-none" style="animation-delay: 0.3s;">
            <!-- 547px width x 830px height aspect ratio preserved -->
            <img src="assets/hero avatar.svg" alt="Gopi Avatar" class="w-[273px] md:w-[400px] lg:w-[547px] h-auto max-h-[85vh] object-contain mx-auto drop-shadow-2xl">
        </div>

        <!-- Layer 3: Foreground Text -->
        <div class="absolute inset-0 flex items-end justify-center z-20 pointer-events-none pb-10 md:pb-20">
            <div class="w-full text-center slide-up" style="animation-delay: 0.5s;">
                <h2 class="text-[9vw] md:text-[8vw] font-bold leading-none text-[#3A3A3A] whitespace-nowrap">
                    Graphic Designer
                </h2>
            </div>
        </div>
        
    </div>
</section>

 

<section id="about" class="relative bg-white flex items-center py-10" aria-label="About Gopi – Graphic Designer">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 w-full">
        <div class="grid grid-cols-1 md:grid-cols-[auto_1fr] gap-6 md:gap-12 lg:gap-16 items-start">
            <div class="h-full flex flex-col justify-between max-w-[600px] mx-auto md:mx-0">
                <div>
                    <h2 class="text-5xl md:text-7xl font-bold text-[#5776E5] mb-6 slide-up" style="animation-delay: 0.1s;">Meet Me</h2>
                    <p class="text-xl md:text-4xl text-gray-700 leading-8 md:leading-[3.75rem] text-justify slide-up" style="animation-delay: 0.2s;">
                        I’m a creative graphic designer with a passion for turning concepts into visuals that inspire.
                        From logos and brand identities to marketing collaterals and digital creatives, I design with the goal
                        of helping businesses communicate their story with clarity and style. For me, design isn’t just decoration—
                        it’s strategy, emotion, and impact combined.
                    </p>
                </div>
                <div class="slide-up" style="animation-delay: 0.3s;">
                    <img src="assets/icon group.svg" alt="Design tools icons: Photoshop, Illustrator, Premiere, After Effects, Figma" class="w-full max-w-[667px] h-auto" loading="lazy" decoding="async"/>
                </div>
            </div>
            <div class="relative flex items-start justify-center md:justify-end slide-up" style="animation-delay: 0.25s;">
                <img src="assets/about avatar.svg" alt="Gopi avatar, graphic designer" class="mt-2 h-[42vh] sm:h-[48vh] md:h-full w-auto object-contain" loading="lazy" decoding="async"/>
            </div>
        </div>
    </div>
</section>

<section id="portfolio" class="py-16 bg-white">
  <div class="container mx-auto px-4 sm:px-6 lg:px-8">
    <h2 class="text-4xl md:text-6xl font-bold text-[#5776E5] mb-10 slide-up" style="animation-delay: 0.1s;">Portfolio</h2>
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
      <a href="pixora.php" class="block rounded-[28px] card-surface shadow-md hover:shadow-lg transition-shadow slide-up" style="animation-delay: 0.15s;">
        <div class="h-44 md:h-52 rounded-t-[28px] overflow-hidden">
          <img src="assets/pixora.svg" alt="Pixora feature logo" class="w-full h-full object-cover" loading="lazy" decoding="async">
        </div>
        <div class="p-5">
          <p class="text-sm text-gray-500">Logo Design</p>
          <h3 class="text-xl font-semibold text-gray-900 mt-1">Pixora</h3>
          <p class="text-gray-600 mt-2 leading-relaxed">
            Modern logo for a technology startup, combining innovation with trust.
            Clean geometric forms create a confident mark across print and digital.
          </p>
        </div>
      </a>
      <a href="techbuds.php" class="block rounded-[28px] card-surface shadow-md hover:shadow-lg transition-shadow slide-up" style="animation-delay: 0.25s;">
        <div class="h-44 md:h-52 rounded-t-[28px] overflow-hidden">
          <img src="assets/techbuds.svg" alt="Tech Buds feature logo" class="w-full h-full object-cover" loading="lazy" decoding="async">
        </div>
        <div class="p-5">
          <p class="text-sm text-gray-500">Logo Design</p>
          <h3 class="text-xl font-semibold text-gray-900 mt-1">Tech Buds</h3>
          <p class="text-gray-600 mt-2 leading-relaxed">
            Icon built from geometric shapes that represent connectivity and growth.
            Reliable and forward looking, ideal for tech ecosystems.
          </p>
        </div>
      </a>
      <a href="jippymart.php" class="block rounded-[28px] card-surface shadow-md hover:shadow-lg transition-shadow slide-up" style="animation-delay: 0.35s;">
        <div class="h-44 md:h-52 rounded-t-[28px] overflow-hidden">
          <img src="assets/jippymart.svg" alt="Jippy Mart feature logo" class="w-full h-full object-cover" loading="lazy" decoding="async">
        </div>
        <div class="p-5">
          <p class="text-sm text-gray-500">Logo Design</p>
          <h3 class="text-xl font-semibold text-gray-900 mt-1">Jippy Mart</h3>
          <p class="text-gray-600 mt-2 leading-relaxed">
            Playful yet professional wordmark for a consumer brand.
            Balanced strokes and warm color convey approachability and everyday delight.
          </p>
        </div>
      </a>
      <div class="rounded-[28px] card-surface shadow-md lg:col-span-1 slide-up" style="animation-delay: 0.45s;">
        <div class="h-44 md:h-52 rounded-t-[28px] overflow-hidden">
          <img src="assets/destro.svg" alt="Destro feature logo" class="w-full h-full object-cover" loading="lazy" decoding="async">
        </div>
        <div class="p-5">
          <p class="text-sm text-gray-500">Logo Design</p>
          <h3 class="text-xl font-semibold text-gray-900 mt-1">Destro</h3>
          <p class="text-gray-600 mt-2 leading-relaxed">
            Bold identity with strong contrast and precise geometry,
            designed to project authority for enterprise-grade solutions.
          </p>
        </div>
      </div>
    </div>
    <div class="mt-12 flex justify-center">
      <a href="#contact" aria-label="Lets Work Together" class="inline-flex items-center gap-3 rounded-full border border-gray-300 bg-white px-6 py-3 text-[#5776E5] font-semibold hover:bg-[#5776E5] hover:text-white transition-colors slide-up" style="animation-delay: 0.55s;">
        Lets Work Together
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor">
          <path fill-rule="evenodd" d="M7.293 4.293a1 1 0 011.414 0l5 5a1 1 0 010 1.414l-5 5a1 1 0 11-1.414-1.414L11.586 10 7.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
        </svg>
      </a>
    </div>
  </div>
</section>
<section id="contact" class="py-16 bg-white">
  <div class="container mx-auto px-4 sm:px-6 lg:px-8">
    <h2 class="text-4xl md:text-6xl font-bold text-[#5776E5] text-center slide-up" style="animation-delay: 0.1s;">Let's Create Together</h2>
    <p class="mt-6 text-center text-gray-700 text-lg md:text-2xl leading-relaxed md:leading-9 slide-up" style="animation-delay: 0.15s;">
      Ready to bring your vision to life? I'd love to hear about your project and discuss how we can create something amazing together.
    </p>
    <div class="mt-12 grid grid-cols-1 md:grid-cols-2 gap-8">
      <div class="space-y-6">
        <div class="rounded-[24px] border border-gray-200 p-6 bg-white shadow-md slide-up" style="animation-delay: 0.2s;">
          <h3 class="text-2xl font-semibold mb-4">Get IN Touch</h3>
          <div class="space-y-4">
            <div class="flex items-center gap-3">
              <span class="relative inline-flex w-10 h-10">
                <img src="assets/Rectangle 19.svg" alt="" class="absolute inset-0 w-full h-full" aria-hidden="true">
                <img src="assets/email.svg" alt="Email icon" class="absolute inset-0 m-auto w-6 h-6">
              </span>
              <div>
                <p class="text-sm text-gray-500">Email</p>
                <p class="font-medium">pixora.art24@gmail.com</p>
              </div>
            </div>
            <div class="flex items-center gap-3">
              <span class="relative inline-flex w-10 h-10">
                <img src="assets/Rectangle 19.svg" alt="" class="absolute inset-0 w-full h-full" aria-hidden="true">
                <img src="assets/phone.svg" alt="Phone icon" class="absolute inset-0 m-auto w-6 h-6">
              </span>
              <div>
                <p class="text-sm text-gray-500">Phone</p>
                <p class="font-medium">+91 9550590174</p>
              </div>
            </div>
            <div class="flex items-center gap-3">
              <span class="relative inline-flex w-10 h-10">
                <img src="assets/Rectangle 19.svg" alt="" class="absolute inset-0 w-full h-full" aria-hidden="true">
                <img src="assets/location.svg" alt="Location icon" class="absolute inset-0 m-auto w-6 h-6">
              </span>
              <div>
                <p class="text-sm text-gray-500">Location</p>
                <p class="font-medium">Ongole, Andhra Pradesh, India</p>
              </div>
            </div>
          </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
          <div class="rounded-[16px] border border-gray-200 bg-white px-5 py-5 shadow-md flex items-center gap-4 slide-up" style="animation-delay: 0.25s;">
            <img src="assets/brand identity icon.svg" alt="Brand Identity icon" class="w-6 h-6">
            <div>
              <p class="font-semibold">Brand Identity</p>
              <p class="text-sm text-gray-600">Logo design, brand guidelines</p>
            </div>
          </div>
          <div class="rounded-[16px] border border-gray-200 bg-white px-5 py-5 shadow-md flex items-center gap-4 slide-up" style="animation-delay: 0.3s;">
            <img src="assets/digital design icon.svg" alt="Digital Design icon" class="w-7 h-7">
            <div>
              <p class="font-semibold">Digital Design</p>
              <p class="text-sm text-gray-600">Web graphics, UI elements</p>
            </div>
          </div>
          <div class="rounded-[16px] border border-gray-200 bg-white px-5 py-5 shadow-md flex items-center gap-4 slide-up" style="animation-delay: 0.35s;">
            <img src="assets/print design icon.svg" alt="Print Design icon" class="w-6 h-6">
            <div>
              <p class="font-semibold">Print Design</p>
              <p class="text-sm text-gray-600">Brochures, posters, reports</p>
            </div>
          </div>
          <div class="rounded-[16px] border border-gray-200 bg-white px-5 py-5 shadow-md flex items-center gap-4 slide-up" style="animation-delay: 0.4s;">
            <img src="assets/packaging-icon.svg" alt="Packaging icon" class="w-7 h-7">
            <div>
              <p class="font-semibold">Packaging</p>
              <p class="text-sm text-gray-600">Product packaging design</p>
            </div>
          </div>
        </div>
      </div>
      <div>
        <form class="rounded-[24px] border border-gray-200 p-6 space-y-5 bg-white shadow-md slide-up" style="animation-delay: 0.45s;">
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-sm text-gray-600 mb-2">First Name</label>
              <input type="text" placeholder="First name" class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-[#5776E5] focus:shadow-md transition-shadow">
            </div>
            <div>
              <label class="block text-sm text-gray-600 mb-2">Last Name</label>
              <input type="text" placeholder="Last name" class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-[#5776E5] focus:shadow-md transition-shadow">
            </div>
          </div>
          <div>
            <label class="block text-sm text-gray-600 mb-2">Email Address</label>
            <input type="email" placeholder="Email address" class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-[#5776E5] focus:shadow-md transition-shadow">
          </div>
          <div>
            <label class="block text-sm text-gray-600 mb-2">Project Type</label>
            <input type="text" placeholder="Project type" class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-[#5776E5] focus:shadow-md transition-shadow">
          </div>
          <div>
            <label class="block text-sm text-gray-600 mb-2">Budget Range</label>
            <input type="text" placeholder="Budget range" class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-[#5776E5] focus:shadow-md transition-shadow">
          </div>
          <div>
            <label class="block text-sm text-gray-600 mb-2">Project Details</label>
            <textarea rows="4" placeholder="Project details" class="w-full rounded-md border border-gray-300 bg-white px-3 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-[#5776E5] focus:shadow-md transition-shadow"></textarea>
          </div>
          <button type="submit" class="w-full sm:w-auto inline-flex items-center gap-2 rounded-full bg-[#5776E5] text-white px-6 py-3 font-semibold hover:bg-[#4665d4]">
            Send Message
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor">
              <path fill-rule="evenodd" d="M7.293 4.293a1 1 0 011.414 0l5 5a1 1 0 010 1.414l-5 5a1 1 0 11-1.414-1.414L11.586 10 7.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
            </svg>
          </button>
        </form>
      </div>
    </div>
  </div>
</section>
<?php include 'includes/footer.php'; ?>
