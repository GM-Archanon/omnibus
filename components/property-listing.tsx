"use client"

import { Card, CardContent } from "@/components/ui/card"
import { Badge } from "@/components/ui/badge"
import { Button } from "@/components/ui/button"
import { MapPin } from "lucide-react"
import Link from "next/link"
import Image from "next/image"

interface Property {
  id: string
  slug: string
  name: string
  location: string
  price: string
  priceNumeric: number
  type: string
  developer: string
  status: string
  image: string
  description: string
}

interface PropertyListingProps {
  properties: Property[]
}

export function PropertyListing({ properties }: PropertyListingProps) {
  if (!properties || properties.length === 0) {
    return (
      <div className="text-center py-12">
        <h3 className="text-xl font-semibold text-gray-900 mb-2">No properties found</h3>
        <p className="text-gray-600">Try adjusting your search filters to see more results.</p>
      </div>
    )
  }

  return (
    <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
      {properties.map((property) => (
        <Card key={property.id} className="overflow-hidden hover:shadow-xl transition-shadow duration-300">
          <div className="relative h-64">
            <Image src={property.image || "/placeholder.svg"} alt={property.name} fill className="object-cover" />
            <div className="absolute top-4 left-4">
              <Badge variant="secondary" className="bg-white/90 text-gray-900">
                {property.status}
              </Badge>
            </div>
          </div>

          <CardContent className="p-6">
            <div className="mb-4">
              <h3 className="text-xl font-bold text-gray-900 mb-2">{property.name}</h3>
              <div className="flex items-center text-gray-600 mb-2">
                <MapPin className="w-4 h-4 mr-1" />
                <span className="text-sm">{property.location}</span>
              </div>
              <p className="text-sm text-gray-600 mb-3">{property.description}</p>
            </div>

            <div className="flex items-center justify-between mb-4">
              <div>
                <div className="text-2xl font-bold text-blue-600">{property.price}</div>
                <div className="text-sm text-gray-500">{property.developer}</div>
              </div>
              <Badge variant="outline">{property.type}</Badge>
            </div>

            <Link href={`/properties/${property.slug}`}>
              <Button className="w-full bg-blue-600 hover:bg-blue-700">View Details</Button>
            </Link>
          </CardContent>
        </Card>
      ))}
    </div>
  )
}
