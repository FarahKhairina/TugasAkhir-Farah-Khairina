
@extends('tokoonline.template')
@section('konten')
  <main class="max-w-4xl mx-auto px-6 py-12 space-y-10">
    <h1 class="text-3xl font-extrabold text-[#7a6651] text-center">Contact Us</h1>
    <div class="bg-white rounded-lg shadow-md p-8">
      <form id="contactForm" class="space-y-6">
        <div>
          <label for="name" class="block mb-2 font-semibold text-[#7a6651]">Name</label>
          <input
            type="text"
            id="name"
            name="name"
            required
            class="w-full px-4 py-2 border border-[#a89f91] rounded focus:outline-none focus:ring-2 focus:ring-[#a89f91] text-[#7a6651]"
            placeholder="Your full name"
          />
        </div>
        <div>
          <label for="email" class="block mb-2 font-semibold text-[#7a6651]">Email</label>
          <input
            type="email"
            id="email"
            name="email"
            required
            class="w-full px-4 py-2 border border-[#a89f91] rounded focus:outline-none focus:ring-2 focus:ring-[#a89f91] text-[#7a6651]"
            placeholder="Your email address"
          />
        </div>
        <div>
          <label for="phone" class="block mb-2 font-semibold text-[#7a6651]">Phone</label>
          <input
            type="tel"
            id="phone"
            name="phone"
            class="w-full px-4 py-2 border border-[#a89f91] rounded focus:outline-none focus:ring-2 focus:ring-[#a89f91] text-[#7a6651]"
            placeholder="Your phone number"
          />
        </div>
        <div>
          <label for="message" class="block mb-2 font-semibold text-[#7a6651]">Message</label>
          <textarea
            id="message"
            name="message"
            rows="5"
            required
            class="w-full px-4 py-2 border border-[#a89f91] rounded focus:outline-none focus:ring-2 focus:ring-[#a89f91] text-[#7a6651]"
            placeholder="Write your message here"
          ></textarea>
        </div>
        <div class="text-center">
          <button
            type="submit"
            class="bg-[#FFB22C] text-white font-semibold rounded-lg px-8 py-3 shadow-md hover:bg-[#7a6651] transition"
          >
            Send Message
          </button>
        </div>
      </form>
    </div>
    <div class="rounded-lg overflow-hidden shadow-md">
      <iframe 
  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3984.4889630570264!2d109.2923633!3d-0.0555604!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e1d596b991d53d9%3A0x148a480160174b30!2sParfum%20Refill%20Bg%20One%20Kobar!5e0!3m2!1sen!2sid!4v1697040000000!5m2!1sen!2sid" 
  width="900px" 
  height="400px" 
  style="border:0;" 
  allowfullscreen="" 
  loading="lazy" 
  referrerpolicy="no-referrer-when-downgrade">
</iframe>

    </div>
  </main>
@endsection
  