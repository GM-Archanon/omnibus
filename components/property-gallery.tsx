"use client"

import { useState } from "react"
import { Button } from "@/components/ui/button"
import { ChevronLeft, ChevronRight, Maximize2 } from "lucide-react"
import type { Property } from "@/data/properties"

interface PropertyGalleryProps {
  property: Property
}

export function PropertyGallery({ property }: PropertyGalleryProps) {
  const [currentImage, setCurrentImage] = useState(0)

  // Generate different images for gallery
  const galleryImages = [
    `https://images.unsplash.com/photo-${property.type === "Condominium" ? "1545324418-cc1a3fa10b02" : property.type === "Townhouse" ? "1570129477492-45c003edd2be" : "1564013799919-ab600027ffc6"}?auto=format&fit=crop&w=800&h=600`,
    `https://images.unsplash.com/photo-1586023492125-27b2c045efd7?auto=format&fit=crop&w=800&h=600`,
    `https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=800&h=600`,
    `https://images.unsplash.com/photo-1484154218962-a197022b5858?auto=format&fit=crop&w=800&h=600`,
    `https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=800&h=600`,
    `https://images.unsplash.com/photo-1449824913935-59a10b8d2000?auto=format&fit=crop&w=800&h=600`,
  ]

  const nextImage = () => {
    setCurrentImage((prev) => (prev + 1) % galleryImages.length)
  }

  const prevImage = () => {
    setCurrentImage((prev) => (prev - 1 + galleryImages.length) % galleryImages.length)
  }

  return (
    <section className="py-16 bg-gray-50">
      <div className="container mx-auto px-4">
        <div className="text-center mb-8">
          <h2 className="text-3xl font-bold text-gray-900 mb-4">Property Gallery</h2>
          <p className="text-lg text-gray-600">Explore every detail of this beautiful property</p>
        </div>

        <div className="max-w-4xl mx-auto">
          {/* Main Image */}
          <div className="relative mb-6 rounded-2xl overflow-hidden">
            <img
              src={galleryImages[currentImage] || "/placeholder.svg"}
              alt={`${property.name} - Image ${currentImage + 1}`}
              className="w-full h-96 md:h-[500px] object-cover"
            />

            {/* Navigation Buttons */}
            <Button
              variant="secondary"
              size="sm"
              className="absolute left-4 top-1/2 transform -translate-y-1/2 bg-white/90 hover:bg-white"
              onClick={prevImage}
            >
              <ChevronLeft className="w-4 h-4" />
            </Button>
            <Button
              variant="secondary"
              size="sm"
              className="absolute right-4 top-1/2 transform -translate-y-1/2 bg-white/90 hover:bg-white"
              onClick={nextImage}
            >
              <ChevronRight className="w-4 h-4" />
            </Button>

            {/* Fullscreen Button */}
            <Button variant="secondary" size="sm" className="absolute top-4 right-4 bg-white/90 hover:bg-white">
              <Maximize2 className="w-4 h-4" />
            </Button>

            {/* Image Counter */}
            <div className="absolute bottom-4 left-4 bg-black/50 text-white px-3 py-1 rounded-lg text-sm">
              {currentImage + 1} / {galleryImages.length}
            </div>
          </div>

          {/* Thumbnail Grid */}
          <div className="grid grid-cols-3 md:grid-cols-6 gap-4">
            {galleryImages.map((image, index) => (
              <button
                key={index}
                onClick={() => setCurrentImage(index)}
                className={`relative rounded-lg overflow-hidden aspect-square ${
                  currentImage === index ? "ring-2 ring-blue-600" : ""
                }`}
              >
                <img
                  src={image || "/placeholder.svg"}
                  alt={`Thumbnail ${index + 1}`}
                  className="w-full h-full object-cover hover:opacity-80 transition-opacity"
                />
              </button>
            ))}
          </div>
        </div>
      </div>
    </section>
  )
}
