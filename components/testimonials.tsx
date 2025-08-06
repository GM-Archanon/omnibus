"use client"

import { Card, CardContent } from "@/components/ui/card"
import { Star, Quote } from "lucide-react"

const testimonials = [
  {
    id: 1,
    name: "Maria Santos",
    location: "Camella Manors, Cavite",
    rating: 5,
    comment:
      "We've been living in Camella Manors for 3 years now and it's been amazing. The community is safe, the amenities are well-maintained, and our kids love the playground. Best investment we ever made!",
    image: "/placeholder.svg?height=80&width=80",
    property: "3BR House & Lot",
  },
  {
    id: 2,
    name: "John & Lisa Cruz",
    location: "Vista Residences, Quezon City",
    rating: 5,
    comment:
      "The location is perfect - close to everything we need. The building management is professional and the amenities are top-notch. We especially love the sky garden and gym facilities.",
    image: "/placeholder.svg?height=80&width=80",
    property: "2BR Condominium",
  },
  {
    id: 3,
    name: "Roberto Dela Cruz",
    location: "Brittany Portofino Heights",
    rating: 5,
    comment:
      "Living here feels like a permanent vacation. The golf course view from our window is breathtaking, and the country club facilities are world-class. Worth every peso!",
    image: "/placeholder.svg?height=80&width=80",
    property: "4BR Luxury Villa",
  },
  {
    id: 4,
    name: "Jennifer Reyes",
    location: "Lumina Soleado, Laguna",
    rating: 4,
    comment:
      "As a first-time homeowner, I was nervous about the process, but the PhilEx Vista team made everything smooth. The house is perfect for my small family and very affordable.",
    image: "/placeholder.svg?height=80&width=80",
    property: "2BR Townhouse",
  },
  {
    id: 5,
    name: "Michael Tan",
    location: "Crown Asia Valenza",
    rating: 5,
    comment:
      "The Italian-inspired architecture is stunning, and the community amenities are fantastic. Our children have made so many friends here. It truly feels like home.",
    image: "/placeholder.svg?height=80&width=80",
    property: "4BR House & Lot",
  },
  {
    id: 6,
    name: "Sarah & David Kim",
    location: "Milano Residences, Makati",
    rating: 5,
    comment:
      "Perfect for our urban lifestyle. Walking distance to the office, great restaurants nearby, and the building has everything we need. The city view is incredible!",
    image: "/placeholder.svg?height=80&width=80",
    property: "3BR Condominium",
  },
]

export function Testimonials() {
  return (
    <section className="py-16 bg-gray-50">
      <div className="container mx-auto px-4">
        <div className="text-center mb-12">
          <h2 className="text-3xl md:text-4xl font-bold text-gray-900 mb-4">What Our Homeowners Say</h2>
          <p className="text-lg text-gray-600 max-w-2xl mx-auto">
            Don't just take our word for it. Here's what our satisfied homeowners have to say about their experience.
          </p>
        </div>

        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          {testimonials.map((testimonial) => (
            <Card key={testimonial.id} className="border-0 shadow-lg hover:shadow-xl transition-shadow duration-300">
              <CardContent className="p-6">
                <div className="flex items-center mb-4">
                  <Quote className="w-8 h-8 text-blue-600 mr-3" />
                  <div className="flex">
                    {[...Array(testimonial.rating)].map((_, i) => (
                      <Star key={i} className="w-4 h-4 fill-yellow-400 text-yellow-400" />
                    ))}
                  </div>
                </div>

                <p className="text-gray-700 mb-6 italic">"{testimonial.comment}"</p>

                <div className="flex items-center">
                  <img
                    src={`https://images.unsplash.com/photo-${testimonial.id === 1 ? "1494790108755-74b967c1c6b" : testimonial.id === 2 ? "1507003211169-0a1dd7228f2d" : testimonial.id === 3 ? "1472099645785-5658abf4ff4e" : testimonial.id === 4 ? "1438761681033-6461ffad8d80" : testimonial.id === 5 ? "1500648767791-00dcc994a43e" : "1507591064344-4c6ce005b128"}?auto=format&fit=crop&w=80&h=80`}
                    alt={testimonial.name}
                    className="w-12 h-12 rounded-full object-cover mr-4"
                  />
                  <div>
                    <h4 className="font-bold text-gray-900">{testimonial.name}</h4>
                    <p className="text-sm text-gray-600">{testimonial.property}</p>
                    <p className="text-sm text-blue-600">{testimonial.location}</p>
                  </div>
                </div>
              </CardContent>
            </Card>
          ))}
        </div>
      </div>
    </section>
  )
}
