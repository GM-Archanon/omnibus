import { Button } from "@/components/ui/button"
import { Card, CardContent } from "@/components/ui/card"
import { Award, Users, MapPin, Shield, Zap, Heart } from "lucide-react"

export function AboutSection() {
  const features = [
    {
      icon: Award,
      title: "Award-Winning Developments",
      description:
        "Recognized for excellence in design, construction, and community development across the Philippines.",
    },
    {
      icon: Users,
      title: "25,000+ Happy Families",
      description: "Over two decades of creating dream homes and building lasting communities nationwide.",
    },
    {
      icon: MapPin,
      title: "Strategic Locations",
      description:
        "Prime locations with easy access to business districts, schools, hospitals, and transportation hubs.",
    },
    {
      icon: Shield,
      title: "Quality Assurance",
      description: "Rigorous quality control and premium materials ensure lasting value and peace of mind.",
    },
    {
      icon: Zap,
      title: "Modern Amenities",
      description: "State-of-the-art facilities including clubhouses, pools, parks, and recreational areas.",
    },
    {
      icon: Heart,
      title: "Customer-Centric",
      description: "Dedicated support team providing personalized service from inquiry to move-in and beyond.",
    },
  ]

  return (
    <section className="py-16 bg-gray-50">
      <div className="container mx-auto px-4">
        <div className="max-w-6xl mx-auto">
          <div className="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mb-16">
            <div>
              <h2 className="text-3xl md:text-4xl font-bold text-gray-900 mb-6">About Omnibus Real Estate</h2>
              <p className="text-lg text-gray-600 mb-6">
                Omnibus Real Estate brings together decades of expertise in real estate development, creating
                exceptional residential communities that combine luxury, affordability, and sustainability.
              </p>
              <p className="text-lg text-gray-600 mb-8">
                From premium subdivisions to modern condominiums, our diverse portfolio offers something for every
                Filipino family's dream of homeownership.
              </p>
              <div className="flex flex-col sm:flex-row gap-4">
                <Button size="lg" className="bg-blue-600 hover:bg-blue-700">
                  Learn More About Us
                </Button>
                <Button size="lg" variant="outline">
                  View Our History
                </Button>
              </div>
            </div>
            <div className="relative">
              <img
                src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=600&h=500"
                alt="Omnibus Real Estate"
                className="rounded-2xl shadow-xl w-full"
              />
              <div className="absolute -bottom-6 -left-6 bg-white rounded-xl p-6 shadow-lg">
                <div className="text-3xl font-bold text-blue-600 mb-1">15+</div>
                <div className="text-sm text-gray-600">Years of Excellence</div>
              </div>
            </div>
          </div>

          {/* Features Grid */}
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            {features.map((feature, index) => (
              <Card key={index} className="border-0 shadow-lg hover:shadow-xl transition-shadow duration-300">
                <CardContent className="p-6 text-center">
                  <div className="w-16 h-16 bg-gradient-to-r from-blue-600 to-green-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <feature.icon className="w-8 h-8 text-white" />
                  </div>
                  <h3 className="text-xl font-bold text-gray-900 mb-3">{feature.title}</h3>
                  <p className="text-gray-600">{feature.description}</p>
                </CardContent>
              </Card>
            ))}
          </div>
        </div>
      </div>
    </section>
  )
}
