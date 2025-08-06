import { Badge } from "@/components/ui/badge"
import { Button } from "@/components/ui/button"
import { Card, CardContent } from "@/components/ui/card"
import { MapPin, Bed, Bath, Square, Car, Calendar, Star, Heart, Share2 } from "lucide-react"
import type { Property } from "@/data/properties"

interface PropertyDetailProps {
  property: Property
}

export function PropertyDetail({ property }: PropertyDetailProps) {
  return (
    <section className="py-8 bg-white">
      <div className="container mx-auto px-4">
        <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
          {/* Main Content */}
          <div className="lg:col-span-2">
            <div className="mb-6">
              <div className="flex items-center gap-2 mb-4">
                <Badge className="bg-blue-600 text-white">
                  <Star className="w-3 h-3 mr-1" />
                  Featured
                </Badge>
                <Badge variant="secondary">{property.type}</Badge>
                <Badge
                  className={`${
                    property.status === "Ready for Occupancy"
                      ? "bg-green-600"
                      : property.status === "Under Construction"
                        ? "bg-orange-600"
                        : "bg-purple-600"
                  } text-white`}
                >
                  {property.status}
                </Badge>
              </div>

              <h1 className="text-3xl md:text-4xl font-bold text-gray-900 mb-4">{property.name}</h1>

              <div className="flex items-center text-gray-600 mb-4">
                <MapPin className="w-5 h-5 mr-2" />
                <span className="text-lg">{property.location}</span>
              </div>

              <div className="text-sm text-gray-500 mb-6">
                Developed by <span className="font-semibold text-blue-600">{property.developer}</span>
              </div>
            </div>

            {/* Hero Image */}
            <div className="relative mb-8 rounded-2xl overflow-hidden">
              <img
                src={`https://images.unsplash.com/photo-${property.type === "Condominium" ? "1545324418-cc1a3fa10b02" : property.type === "Townhouse" ? "1570129477492-45c003edd2be" : "1564013799919-ab600027ffc6"}?auto=format&fit=crop&w=800&h=500`}
                alt={property.name}
                className="w-full h-96 object-cover"
              />
              <div className="absolute top-4 right-4 flex gap-2">
                <Button size="sm" variant="secondary" className="bg-white/90 hover:bg-white">
                  <Heart className="w-4 h-4" />
                </Button>
                <Button size="sm" variant="secondary" className="bg-white/90 hover:bg-white">
                  <Share2 className="w-4 h-4" />
                </Button>
              </div>
              <div className="absolute bottom-4 left-4">
                <div className="bg-white/90 backdrop-blur-sm rounded-lg px-4 py-2 flex items-center gap-2">
                  <Star className="w-4 h-4 fill-yellow-400 text-yellow-400" />
                  <span className="font-medium">{property.rating}</span>
                  <span className="text-sm text-gray-600">(124 reviews)</span>
                </div>
              </div>
            </div>

            {/* Property Details */}
            <div className="grid grid-cols-2 md:grid-cols-4 gap-6 mb-8">
              <div className="text-center p-4 bg-gray-50 rounded-lg">
                <Bed className="w-8 h-8 text-blue-600 mx-auto mb-2" />
                <div className="text-2xl font-bold text-gray-900">{property.beds}</div>
                <div className="text-sm text-gray-600">Bedrooms</div>
              </div>
              <div className="text-center p-4 bg-gray-50 rounded-lg">
                <Bath className="w-8 h-8 text-blue-600 mx-auto mb-2" />
                <div className="text-2xl font-bold text-gray-900">{property.baths}</div>
                <div className="text-sm text-gray-600">Bathrooms</div>
              </div>
              <div className="text-center p-4 bg-gray-50 rounded-lg">
                <Square className="w-8 h-8 text-blue-600 mx-auto mb-2" />
                <div className="text-2xl font-bold text-gray-900">{property.area}</div>
                <div className="text-sm text-gray-600">Floor Area</div>
              </div>
              <div className="text-center p-4 bg-gray-50 rounded-lg">
                <Car className="w-8 h-8 text-blue-600 mx-auto mb-2" />
                <div className="text-2xl font-bold text-gray-900">{property.parking || 1}</div>
                <div className="text-sm text-gray-600">Parking</div>
              </div>
            </div>

            {/* Description */}
            <div className="mb-8">
              <h2 className="text-2xl font-bold text-gray-900 mb-4">About This Property</h2>
              <p className="text-gray-700 leading-relaxed">{property.description}</p>
            </div>
          </div>

          {/* Sidebar */}
          <div className="lg:col-span-1">
            <Card className="sticky top-24 border-0 shadow-xl">
              <CardContent className="p-6">
                <div className="text-center mb-6">
                  <div className="text-3xl font-bold text-blue-600 mb-2">{property.price}</div>
                  <div className="text-lg text-gray-600 mb-4">Monthly: {property.monthlyPayment}</div>
                  <div className="flex items-center justify-center text-green-600 mb-6">
                    <Calendar className="w-4 h-4 mr-2" />
                    <span className="font-medium">{property.turnover}</span>
                  </div>
                </div>

                <div className="space-y-4 mb-6">
                  <Button className="w-full bg-blue-600 hover:bg-blue-700 text-lg py-3">Schedule a Tour</Button>
                  <Button variant="outline" className="w-full text-lg py-3 bg-transparent">
                    Request Information
                  </Button>
                  <Button variant="outline" className="w-full text-lg py-3 bg-transparent">
                    Calculate Mortgage
                  </Button>
                </div>

                <div className="border-t pt-6">
                  <h3 className="font-semibold text-gray-900 mb-4">Contact Agent</h3>
                  <div className="flex items-center mb-4">
                    <img
                      src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=100&h=100"
                      alt="Agent"
                      className="w-12 h-12 rounded-full object-cover mr-3"
                    />
                    <div>
                      <div className="font-medium text-gray-900">Juan Dela Cruz</div>
                      <div className="text-sm text-gray-600">Senior Property Consultant</div>
                    </div>
                  </div>
                  <div className="space-y-2 text-sm">
                    <div className="flex justify-between">
                      <span className="text-gray-600">Phone:</span>
                      <span className="text-gray-900">+63 917 123 4567</span>
                    </div>
                    <div className="flex justify-between">
                      <span className="text-gray-600">Email:</span>
                      <span className="text-gray-900">juan@philexvista.com</span>
                    </div>
                  </div>
                </div>
              </CardContent>
            </Card>
          </div>
        </div>
      </div>
    </section>
  )
}
