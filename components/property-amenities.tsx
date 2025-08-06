import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card"
import {
  Waves,
  Dumbbell,
  Car,
  Shield,
  Trees,
  Users,
  Gamepad2,
  Utensils,
  Wifi,
  ShoppingBag,
  GraduationCap,
  Heart,
} from "lucide-react"
import type { Property } from "@/data/properties"

interface PropertyAmenitiesProps {
  property: Property
}

export function PropertyAmenities({ property }: PropertyAmenitiesProps) {
  // Map amenities to icons
  const amenityIcons: { [key: string]: any } = {
    "Swimming Pool": Waves,
    Gym: Dumbbell,
    Parking: Car,
    "24/7 Security": Shield,
    Security: Shield,
    Garden: Trees,
    Clubhouse: Users,
    Playground: Gamepad2,
    "Basketball Court": Gamepad2,
    "Tennis Court": Gamepad2,
    "Function Room": Users,
    "Business Center": Users,
    "Sky Garden": Trees,
    "Sky Lounge": Users,
    Concierge: Users,
    "Jogging Path": Heart,
    "Jogging Trail": Heart,
    "Multi-purpose Hall": Users,
    "Fine Dining": Utensils,
    "Shopping Mall Access": ShoppingBag,
    "Mall Access": ShoppingBag,
    Spa: Heart,
    "Golf Course": Trees,
    "Country Club": Users,
    "Private Pool": Waves,
    "Maid's Quarter": Users,
    "Study Room": GraduationCap,
    Study: GraduationCap,
    "2-Car Garage": Car,
    "Maid's Room": Users,
    Parks: Trees,
    Gazebo: Trees,
    WiFi: Wifi,
  }

  const getAmenityIcon = (amenity: string) => {
    const Icon = amenityIcons[amenity] || Users
    return Icon
  }

  // Group amenities by category
  const categorizedAmenities = {
    "Recreation & Leisure": property.amenities.filter((a) =>
      [
        "Swimming Pool",
        "Gym",
        "Playground",
        "Basketball Court",
        "Tennis Court",
        "Golf Course",
        "Spa",
        "Sky Lounge",
      ].includes(a),
    ),
    "Community Facilities": property.amenities.filter((a) =>
      ["Clubhouse", "Function Room", "Business Center", "Multi-purpose Hall", "Country Club"].includes(a),
    ),
    "Security & Services": property.amenities.filter((a) =>
      ["24/7 Security", "Security", "Concierge", "Parking", "2-Car Garage"].includes(a),
    ),
    "Outdoor Spaces": property.amenities.filter((a) =>
      ["Garden", "Sky Garden", "Parks", "Jogging Path", "Jogging Trail", "Gazebo", "Trees"].includes(a),
    ),
    Convenience: property.amenities.filter((a) =>
      ["Shopping Mall Access", "Mall Access", "Fine Dining", "WiFi"].includes(a),
    ),
    "Additional Features": property.amenities.filter(
      (a) =>
        ![
          "Swimming Pool",
          "Gym",
          "Playground",
          "Basketball Court",
          "Tennis Court",
          "Golf Course",
          "Spa",
          "Sky Lounge",
          "Clubhouse",
          "Function Room",
          "Business Center",
          "Multi-purpose Hall",
          "Country Club",
          "24/7 Security",
          "Security",
          "Concierge",
          "Parking",
          "2-Car Garage",
          "Garden",
          "Sky Garden",
          "Parks",
          "Jogging Path",
          "Jogging Trail",
          "Gazebo",
          "Trees",
          "Shopping Mall Access",
          "Mall Access",
          "Fine Dining",
          "WiFi",
        ].includes(a),
    ),
  }

  return (
    <section className="py-16 bg-white">
      <div className="container mx-auto px-4">
        <div className="text-center mb-12">
          <h2 className="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Amenities & Features</h2>
          <p className="text-lg text-gray-600 max-w-2xl mx-auto">
            Discover the premium amenities and features that make {property.name} the perfect place to call home
          </p>
        </div>

        <div className="max-w-6xl mx-auto">
          {/* All Amenities Grid */}
          <div className="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 mb-12">
            {property.amenities.map((amenity, index) => {
              const Icon = getAmenityIcon(amenity)
              return (
                <Card key={index} className="border-0 shadow-lg hover:shadow-xl transition-all duration-300 group">
                  <CardContent className="p-6 text-center">
                    <div className="w-16 h-16 bg-gradient-to-r from-blue-600 to-green-600 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                      <Icon className="w-8 h-8 text-white" />
                    </div>
                    <h3 className="font-semibold text-gray-900 text-sm">{amenity}</h3>
                  </CardContent>
                </Card>
              )
            })}
          </div>

          {/* Categorized Amenities */}
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            {Object.entries(categorizedAmenities).map(([category, amenities]) => {
              if (amenities.length === 0) return null

              return (
                <Card key={category} className="border-0 shadow-lg">
                  <CardHeader>
                    <CardTitle className="text-lg text-gray-900">{category}</CardTitle>
                  </CardHeader>
                  <CardContent>
                    <ul className="space-y-3">
                      {amenities.map((amenity, index) => {
                        const Icon = getAmenityIcon(amenity)
                        return (
                          <li key={index} className="flex items-center space-x-3">
                            <Icon className="w-5 h-5 text-blue-600 flex-shrink-0" />
                            <span className="text-gray-700">{amenity}</span>
                          </li>
                        )
                      })}
                    </ul>
                  </CardContent>
                </Card>
              )
            })}
          </div>

          {/* Amenities Highlight */}
          <div className="mt-16 bg-gradient-to-r from-blue-600 to-green-600 rounded-2xl p-8 text-white">
            <div className="text-center">
              <h3 className="text-2xl md:text-3xl font-bold mb-4">Resort-Style Living</h3>
              <p className="text-lg opacity-90 mb-6 max-w-2xl mx-auto">
                Experience the perfect blend of luxury and convenience with our world-class amenities designed for
                modern living
              </p>
              <div className="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div className="text-center">
                  <div className="text-2xl font-bold mb-1">{property.amenities.length}+</div>
                  <div className="text-sm opacity-90">Premium Amenities</div>
                </div>
                <div className="text-center">
                  <div className="text-2xl font-bold mb-1">24/7</div>
                  <div className="text-sm opacity-90">Security & Services</div>
                </div>
                <div className="text-center">
                  <div className="text-2xl font-bold mb-1">100%</div>
                  <div className="text-sm opacity-90">Well-Maintained</div>
                </div>
                <div className="text-center">
                  <div className="text-2xl font-bold mb-1">5★</div>
                  <div className="text-sm opacity-90">Resident Rating</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  )
}
