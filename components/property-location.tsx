import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card"
import { Button } from "@/components/ui/button"
import { MapPin, Car, Train, Plane, GraduationCap, ShoppingBag, Heart, Building } from "lucide-react"
import type { Property } from "@/data/properties"

interface PropertyLocationProps {
  property: Property
}

export function PropertyLocation({ property }: PropertyLocationProps) {
  // Mock nearby places based on location
  const getNearbyPlaces = (location: string) => {
    const places = {
      "Makati City": {
        schools: ["Ateneo Graduate School", "De La Salle University", "University of Makati"],
        shopping: ["Greenbelt Mall", "Glorietta", "Power Plant Mall", "Ayala Museum"],
        hospitals: ["Makati Medical Center", "Asian Hospital", "Cardinal Santos Medical Center"],
        business: ["Ayala Avenue", "BGC", "Ortigas Center"],
      },
      "Quezon City": {
        schools: ["University of the Philippines", "Ateneo de Manila", "Miriam College"],
        shopping: ["SM North EDSA", "TriNoma", "Gateway Mall", "UP Town Center"],
        hospitals: ["Philippine Heart Center", "Veterans Memorial Medical Center", "St. Luke's QC"],
        business: ["Eastwood City", "Araneta Coliseum", "Smart Araneta Coliseum"],
      },
      "Taguig City": {
        schools: ["International School Manila", "British School Manila", "Enderun Colleges"],
        shopping: ["BGC Central Square", "SM Aura", "Market! Market!", "Venice Grand Canal"],
        hospitals: ["St. Luke's BGC", "Asian Hospital", "Medical City"],
        business: ["Bonifacio Global City", "McKinley Hill", "C5 Business District"],
      },
      Cavite: {
        schools: ["De La Salle University Dasmariñas", "Cavite State University", "Lyceum of the Philippines"],
        shopping: ["SM Dasmarinas", "Robinsons Imus", "Walter Mart Dasma", "Ayala Malls Vermosa"],
        hospitals: ["Asian Hospital", "De La Salle Medical Center", "Medical Center Imus"],
        business: ["Cavite Economic Zone", "Gateway Business Park", "Vermosa"],
      },
      Laguna: {
        schools: ["University of the Philippines Los Baños", "Malayan Colleges Laguna", "Miriam College"],
        shopping: ["Nuvali", "Solenad Mall", "SM Calamba", "Robinsons Calamba"],
        hospitals: ["Calamba Medical Center", "Laguna Medical Center", "Asian Hospital"],
        business: ["Nuvali Business District", "Laguna Technopark", "Light Industry Science Park"],
      },
    }

    // Find matching location or use default
    const locationKey = Object.keys(places).find((key) => location.includes(key.split(" ")[0])) || "Makati City"
    return places[locationKey as keyof typeof places] || places["Makati City"]
  }

  const nearbyPlaces = getNearbyPlaces(property.location)

  const categories = [
    {
      title: "Educational Institutions",
      icon: GraduationCap,
      places: nearbyPlaces.schools,
      color: "text-blue-600",
    },
    {
      title: "Shopping & Entertainment",
      icon: ShoppingBag,
      places: nearbyPlaces.shopping,
      color: "text-green-600",
    },
    {
      title: "Healthcare Facilities",
      icon: Heart,
      places: nearbyPlaces.hospitals,
      color: "text-red-600",
    },
    {
      title: "Business Districts",
      icon: Building,
      places: nearbyPlaces.business,
      color: "text-purple-600",
    },
  ]

  return (
    <section className="py-16 bg-gray-50">
      <div className="container mx-auto px-4">
        <div className="text-center mb-12">
          <h2 className="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Prime Location</h2>
          <p className="text-lg text-gray-600 max-w-2xl mx-auto">
            {property.name} is strategically located in {property.location}, providing easy access to key destinations
          </p>
        </div>

        <div className="max-w-6xl mx-auto">
          {/* Location Overview */}
          <Card className="border-0 shadow-xl mb-12">
            <CardContent className="p-0">
              <div className="grid grid-cols-1 lg:grid-cols-2">
                {/* Map Placeholder */}
                <div className="h-96 bg-gray-200 flex items-center justify-center">
                  <div className="text-center">
                    <MapPin className="w-16 h-16 text-gray-400 mx-auto mb-4" />
                    <p className="text-gray-600 mb-4">Interactive map showing {property.name}</p>
                    <Button className="bg-blue-600 hover:bg-blue-700">View on Google Maps</Button>
                  </div>
                </div>

                {/* Location Details */}
                <div className="p-8">
                  <h3 className="text-2xl font-bold text-gray-900 mb-6">Location Highlights</h3>

                  <div className="space-y-6">
                    <div className="flex items-start space-x-4">
                      <Car className="w-6 h-6 text-blue-600 mt-1 flex-shrink-0" />
                      <div>
                        <h4 className="font-semibold text-gray-900 mb-2">Transportation Access</h4>
                        <p className="text-gray-600 text-sm">
                          Easy access to major highways and public transportation. Multiple bus routes and jeepney lines
                          available.
                        </p>
                      </div>
                    </div>

                    <div className="flex items-start space-x-4">
                      <Train className="w-6 h-6 text-green-600 mt-1 flex-shrink-0" />
                      <div>
                        <h4 className="font-semibold text-gray-900 mb-2">Public Transit</h4>
                        <p className="text-gray-600 text-sm">
                          Near MRT/LRT stations and major bus terminals for convenient commuting to Metro Manila.
                        </p>
                      </div>
                    </div>

                    <div className="flex items-start space-x-4">
                      <Plane className="w-6 h-6 text-purple-600 mt-1 flex-shrink-0" />
                      <div>
                        <h4 className="font-semibold text-gray-900 mb-2">Airport Access</h4>
                        <p className="text-gray-600 text-sm">
                          Convenient access to NAIA and other major airports via expressways and public transport.
                        </p>
                      </div>
                    </div>
                  </div>

                  <div className="mt-8 p-4 bg-blue-50 rounded-lg">
                    <h4 className="font-semibold text-blue-900 mb-2">Address</h4>
                    <p className="text-blue-800">{property.location}</p>
                  </div>
                </div>
              </div>
            </CardContent>
          </Card>

          {/* Nearby Places */}
          <div className="grid grid-cols-1 md:grid-cols-2 gap-8">
            {categories.map((category, index) => (
              <Card key={index} className="border-0 shadow-lg hover:shadow-xl transition-shadow duration-300">
                <CardHeader>
                  <CardTitle className="flex items-center space-x-3">
                    <category.icon className={`w-6 h-6 ${category.color}`} />
                    <span className="text-gray-900">{category.title}</span>
                  </CardTitle>
                </CardHeader>
                <CardContent>
                  <ul className="space-y-3">
                    {category.places.map((place, placeIndex) => (
                      <li key={placeIndex} className="flex items-center space-x-3">
                        <div className={`w-2 h-2 rounded-full ${category.color.replace("text-", "bg-")}`}></div>
                        <span className="text-gray-700">{place}</span>
                      </li>
                    ))}
                  </ul>
                </CardContent>
              </Card>
            ))}
          </div>

          {/* Distance Information */}
          <div className="mt-12 bg-gradient-to-r from-blue-600 to-green-600 rounded-2xl p-8 text-white">
            <div className="text-center mb-8">
              <h3 className="text-2xl md:text-3xl font-bold mb-4">Travel Times</h3>
              <p className="text-lg opacity-90">Approximate travel times to key destinations</p>
            </div>

            <div className="grid grid-cols-2 md:grid-cols-4 gap-6">
              <div className="text-center">
                <div className="text-2xl font-bold mb-1">15 min</div>
                <div className="text-sm opacity-90">To CBD</div>
              </div>
              <div className="text-center">
                <div className="text-2xl font-bold mb-1">30 min</div>
                <div className="text-sm opacity-90">To Airport</div>
              </div>
              <div className="text-center">
                <div className="text-2xl font-bold mb-1">5 min</div>
                <div className="text-sm opacity-90">To Mall</div>
              </div>
              <div className="text-center">
                <div className="text-2xl font-bold mb-1">10 min</div>
                <div className="text-sm opacity-90">To School</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  )
}
