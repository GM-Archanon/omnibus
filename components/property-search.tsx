"use client"

import { useState } from "react"
import { Button } from "@/components/ui/button"
import { Input } from "@/components/ui/input"
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "@/components/ui/select"
import { Search } from "lucide-react"

export function PropertySearch() {
  const [searchQuery, setSearchQuery] = useState("")
  const [location, setLocation] = useState("")
  const [propertyType, setPropertyType] = useState("")
  const [priceRange, setPriceRange] = useState("")

  return (
    <section className="py-16 bg-gray-50">
      <div className="container mx-auto px-4">
        <div className="max-w-6xl mx-auto">
          <div className="text-center mb-12">
            <h2 className="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Find Your Perfect Property</h2>
            <p className="text-lg text-gray-600 max-w-2xl mx-auto">
              Search through our extensive collection of premium properties across the Philippines
            </p>
          </div>

          {/* Search Form */}
          <div className="bg-white rounded-2xl shadow-xl p-6 md:p-8">
            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
              <div className="lg:col-span-2">
                <label className="block text-sm font-medium text-gray-700 mb-2">Search Properties</label>
                <div className="relative">
                  <Search className="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-5 h-5" />
                  <Input
                    placeholder="Enter property name or keyword"
                    value={searchQuery}
                    onChange={(e) => setSearchQuery(e.target.value)}
                    className="pl-10 h-12"
                  />
                </div>
              </div>

              <div>
                <label className="block text-sm font-medium text-gray-700 mb-2">Location</label>
                <Select value={location} onValueChange={setLocation}>
                  <SelectTrigger className="h-12">
                    <SelectValue placeholder="Select location" />
                  </SelectTrigger>
                  <SelectContent>
                    <SelectItem value="metro-manila">Metro Manila</SelectItem>
                    <SelectItem value="cavite">Cavite</SelectItem>
                    <SelectItem value="laguna">Laguna</SelectItem>
                    <SelectItem value="rizal">Rizal</SelectItem>
                    <SelectItem value="bulacan">Bulacan</SelectItem>
                    <SelectItem value="cebu">Cebu</SelectItem>
                    <SelectItem value="davao">Davao</SelectItem>
                  </SelectContent>
                </Select>
              </div>

              <div>
                <label className="block text-sm font-medium text-gray-700 mb-2">Property Type</label>
                <Select value={propertyType} onValueChange={setPropertyType}>
                  <SelectTrigger className="h-12">
                    <SelectValue placeholder="Property type" />
                  </SelectTrigger>
                  <SelectContent>
                    <SelectItem value="house-lot">House & Lot</SelectItem>
                    <SelectItem value="condominium">Condominium</SelectItem>
                    <SelectItem value="townhouse">Townhouse</SelectItem>
                    <SelectItem value="lot-only">Lot Only</SelectItem>
                  </SelectContent>
                </Select>
              </div>

              <div>
                <label className="block text-sm font-medium text-gray-700 mb-2">Price Range</label>
                <Select value={priceRange} onValueChange={setPriceRange}>
                  <SelectTrigger className="h-12">
                    <SelectValue placeholder="Price range" />
                  </SelectTrigger>
                  <SelectContent>
                    <SelectItem value="under-2m">Under ₱2M</SelectItem>
                    <SelectItem value="2m-5m">₱2M - ₱5M</SelectItem>
                    <SelectItem value="5m-10m">₱5M - ₱10M</SelectItem>
                    <SelectItem value="10m-20m">₱10M - ₱20M</SelectItem>
                    <SelectItem value="above-20m">Above ₱20M</SelectItem>
                  </SelectContent>
                </Select>
              </div>
            </div>

            <div className="flex flex-col sm:flex-row gap-4">
              <Button className="flex-1 bg-blue-600 hover:bg-blue-700 h-12 text-lg">
                <Search className="w-5 h-5 mr-2" />
                Search Properties
              </Button>
              <Button variant="outline" className="h-12 px-8 bg-transparent">
                Advanced Search
              </Button>
            </div>
          </div>
        </div>
      </div>
    </section>
  )
}
