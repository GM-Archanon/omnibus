"use client"

import { useState } from "react"
import { Button } from "@/components/ui/button"
import { Badge } from "@/components/ui/badge"
import { Card, CardContent } from "@/components/ui/card"
import { MapPin, Bed, Bath, Square, Star, Heart, Eye } from "lucide-react"
import { allProperties, type Property } from "@/data/properties"
import Link from "next/link"

interface SimilarPropertiesProps {
  currentProperty: Property
}

export function SimilarProperties({ currentProperty }: SimilarPropertiesProps) {
  const [favorites, setFavorites] = useState<number[]>([])

  // Find similar properties based on type, price range, and location
  const getSimilarProperties = () => {
    const currentPrice = Number.parseInt(currentProperty.price.replace(/[₱,]/g, ""))
    const priceRange = currentPrice * 0.3 // 30% price range

    return allProperties
      .filter(
        (property) =>
          property.id !== currentProperty.id &&
          (property.type === currentProperty.type ||
            property.location.includes(currentProperty.location.split(",")[0]) ||
            Math.abs(Number.parseInt(property.price.replace(/[₱,]/g, "")) - currentPrice) <= priceRange),
      )
      .slice(0, 3)
  }

  const similarProperties = getSimilarProperties()

  const toggleFavorite = (id: number) => {
    setFavorites((prev) => (prev.includes(id) ? prev.filter((fav) => fav !== id) : [...prev, id]))
  }

  if (similarProperties.length === 0) {
    return null
  }

  return (
    <section className="py-16 bg-white">
      <div className="container mx-auto px-4">
        <div className="text-center mb-12">
          <h2 className="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Similar Properties</h2>
          <p className="text-lg text-gray-600 max-w-2xl mx-auto">
            Explore other properties that might interest you based on your preferences
          </p>
        </div>

        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          {similarProperties.map((property) => (
            <Card
              key={property.id}
              className="group overflow-hidden hover:shadow-xl transition-all duration-300 border-0 shadow-lg"
            >
              <div className="relative overflow-hidden">
                <img
                  src={`https://images.unsplash.com/photo-${property.type === "Condominium" ? "1545324418-cc1a3fa10b02" : property.type === "Townhouse" ? "1570129477492-45c003edd2be" : "1564013799919-ab600027ffc6"}?auto=format&fit=crop&w=400&h=300`}
                  alt={property.name}
                  className="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-300"
                />
                <div className="absolute top-4 left-4 flex gap-2">
                  {property.featured && (
                    <Badge className="bg-blue-600 text-white">
                      <Star className="w-3 h-3 mr-1" />
                      Featured
                    </Badge>
                  )}
                  <Badge variant="secondary" className="bg-white/90 text-gray-900">
                    {property.type}
                  </Badge>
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
                <div className="absolute top-4 right-4 flex gap-2">
                  <Button
                    size="sm"
                    variant="secondary"
                    className="w-8 h-8 p-0 bg-white/90 hover:bg-white"
                    onClick={() => toggleFavorite(property.id)}
                  >
                    <Heart
                      className={`w-4 h-4 ${favorites.includes(property.id) ? "fill-red-500 text-red-500" : "text-gray-600"}`}
                    />
                  </Button>
                  <Button size="sm" variant="secondary" className="w-8 h-8 p-0 bg-white/90 hover:bg-white">
                    <Eye className="w-4 h-4 text-gray-600" />
                  </Button>
                </div>
                <div className="absolute bottom-4 right-4">
                  <div className="bg-white/90 backdrop-blur-sm rounded-lg px-3 py-1 flex items-center gap-1">
                    <Star className="w-4 h-4 fill-yellow-400 text-yellow-400" />
                    <span className="text-sm font-medium">{property.rating}</span>
                  </div>
                </div>
              </div>

              <CardContent className="p-6">
                <div className="mb-4">
                  <h3 className="text-xl font-bold text-gray-900 mb-2 group-hover:text-blue-600 transition-colors">
                    {property.name}
                  </h3>
                  <div className="flex items-center text-gray-600 mb-2">
                    <MapPin className="w-4 h-4 mr-1" />
                    <span className="text-sm">{property.location}</span>
                  </div>
                  <div className="text-sm text-gray-500 mb-3">by {property.developer}</div>
                  <div className="flex items-center justify-between mb-4">
                    <div>
                      <div className="text-2xl font-bold text-blue-600">{property.price}</div>
                      <div className="text-sm text-gray-500">Monthly: {property.monthlyPayment}</div>
                    </div>
                    <div className="text-right">
                      <div className="text-sm font-medium text-green-600">{property.turnover}</div>
                    </div>
                  </div>
                </div>

                <div className="flex items-center justify-between text-sm text-gray-600 mb-4">
                  <div className="flex items-center">
                    <Bed className="w-4 h-4 mr-1" />
                    <span>{property.beds} beds</span>
                  </div>
                  <div className="flex items-center">
                    <Bath className="w-4 h-4 mr-1" />
                    <span>{property.baths} baths</span>
                  </div>
                  <div className="flex items-center">
                    <Square className="w-4 h-4 mr-1" />
                    <span>{property.area}</span>
                  </div>
                </div>

                <div className="mb-4">
                  <div className="text-xs text-gray-500 mb-2">Key Amenities:</div>
                  <div className="flex flex-wrap gap-1">
                    {property.amenities.slice(0, 2).map((amenity, idx) => (
                      <span key={idx} className="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded">
                        {amenity}
                      </span>
                    ))}
                    {property.amenities.length > 2 && (
                      <span className="text-xs text-blue-600">+{property.amenities.length - 2} more</span>
                    )}
                  </div>
                </div>

                <div className="flex gap-2">
                  <Link
                    href={`/properties/${property.name
                      .toLowerCase()
                      .replace(/\s+/g, "-")
                      .replace(/[^a-z0-9-]/g, "")}`}
                    className="flex-1"
                  >
                    <Button className="w-full bg-blue-600 hover:bg-blue-700">View Details</Button>
                  </Link>
                  <Button variant="outline" className="flex-1 bg-transparent">
                    Compare
                  </Button>
                </div>
              </CardContent>
            </Card>
          ))}
        </div>

        <div className="text-center mt-12">
          <Link href="/properties">
            <Button size="lg" variant="outline" className="px-8 bg-transparent">
              View All Properties
            </Button>
          </Link>
        </div>
      </div>
    </section>
  )
}
