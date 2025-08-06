import { Button } from "@/components/ui/button"
import { Phone, Mail, MapPin, MessageCircle } from "lucide-react"

export function ContactHero() {
  return (
    <section className="relative py-24 bg-gradient-to-r from-blue-600 to-green-600 text-white overflow-hidden">
      <div className="absolute inset-0">
        <img
          src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1920&h=800"
          alt="Modern office building"
          className="w-full h-full object-cover opacity-20"
        />
      </div>

      <div className="relative container mx-auto px-4 text-center">
        <h1 className="text-4xl md:text-6xl font-bold mb-6">Get In Touch</h1>
        <p className="text-xl md:text-2xl mb-12 max-w-3xl mx-auto opacity-90">
          Ready to find your dream property? Our expert team is here to help you every step of the way. Contact us today
          and let's make your homeownership dreams a reality.
        </p>

        {/* Quick Contact Options */}
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 max-w-4xl mx-auto mb-12">
          <div className="bg-white/10 backdrop-blur-sm rounded-xl p-6 hover:bg-white/20 transition-all duration-300">
            <Phone className="w-8 h-8 mx-auto mb-4" />
            <h3 className="font-bold mb-2">Call Us</h3>
            <p className="text-sm opacity-90">+63 2 8888 8888</p>
            <p className="text-xs opacity-75">Mon-Sat 8AM-6PM</p>
          </div>

          <div className="bg-white/10 backdrop-blur-sm rounded-xl p-6 hover:bg-white/20 transition-all duration-300">
            <Mail className="w-8 h-8 mx-auto mb-4" />
            <h3 className="font-bold mb-2">Email Us</h3>
            <p className="text-sm opacity-90">info@philexvista.com</p>
            <p className="text-xs opacity-75">24/7 Response</p>
          </div>

          <div className="bg-white/10 backdrop-blur-sm rounded-xl p-6 hover:bg-white/20 transition-all duration-300">
            <MapPin className="w-8 h-8 mx-auto mb-4" />
            <h3 className="font-bold mb-2">Visit Us</h3>
            <p className="text-sm opacity-90">Makati City</p>
            <p className="text-xs opacity-75">Mon-Fri 9AM-5PM</p>
          </div>

          <div className="bg-white/10 backdrop-blur-sm rounded-xl p-6 hover:bg-white/20 transition-all duration-300">
            <MessageCircle className="w-8 h-8 mx-auto mb-4" />
            <h3 className="font-bold mb-2">Live Chat</h3>
            <p className="text-sm opacity-90">Available Now</p>
            <p className="text-xs opacity-75">Instant Support</p>
          </div>
        </div>

        <div className="flex flex-col sm:flex-row gap-4 justify-center">
          <Button size="lg" className="bg-white text-blue-600 hover:bg-gray-100 text-lg px-8 py-4">
            Schedule a Meeting
          </Button>
          <Button
            size="lg"
            variant="outline"
            className="text-white border-white hover:bg-white hover:text-blue-600 text-lg px-8 py-4 bg-transparent"
          >
            Request Callback
          </Button>
        </div>
      </div>
    </section>
  )
}
