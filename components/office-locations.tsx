import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card"
import { Button } from "@/components/ui/button"
import { MapPin, Phone, Clock, Mail, Navigation } from "lucide-react"

export function OfficeLocations() {
  const offices = [
    {
      name: "Main Office - Makati",
      address: "123 Ayala Avenue, Makati City, Metro Manila 1226",
      phone: "+63 2 8888 8888",
      email: "makati@philexvista.com",
      hours: "Monday - Friday: 9:00 AM - 6:00 PM\nSaturday: 9:00 AM - 4:00 PM\nSunday: Closed",
      image: "https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=400&h=300",
      isMain: true,
    },
    {
      name: "Quezon City Branch",
      address: "456 EDSA, Quezon City, Metro Manila 1100",
      phone: "+63 2 7777 7777",
      email: "qc@philexvista.com",
      hours: "Monday - Friday: 9:00 AM - 6:00 PM\nSaturday: 9:00 AM - 4:00 PM\nSunday: Closed",
      image: "https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=400&h=300",
      isMain: false,
    },
    {
      name: "Cavite Sales Office",
      address: "789 Aguinaldo Highway, Imus, Cavite 4103",
      phone: "+63 46 123 4567",
      email: "cavite@philexvista.com",
      hours: "Monday - Friday: 9:00 AM - 6:00 PM\nSaturday: 9:00 AM - 5:00 PM\nSunday: 10:00 AM - 3:00 PM",
      image: "https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=400&h=300",
      isMain: false,
    },
    {
      name: "Laguna Sales Office",
      address: "321 National Highway, Sta. Rosa, Laguna 4026",
      phone: "+63 49 987 6543",
      email: "laguna@philexvista.com",
      hours: "Monday - Friday: 9:00 AM - 6:00 PM\nSaturday: 9:00 AM - 5:00 PM\nSunday: 10:00 AM - 3:00 PM",
      image: "https://images.unsplash.com/photo-1545324418-cc1a3fa10b02?auto=format&fit=crop&w=400&h=300",
      isMain: false,
    },
  ]

  return (
    <section className="py-16 bg-gray-50">
      <div className="container mx-auto px-4">
        <div className="text-center mb-12">
          <h2 className="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Our Office Locations</h2>
          <p className="text-lg text-gray-600 max-w-2xl mx-auto">
            Visit us at any of our convenient locations across Metro Manila and nearby provinces
          </p>
        </div>

        <div className="grid grid-cols-1 md:grid-cols-2 gap-8">
          {offices.map((office, index) => (
            <Card
              key={index}
              className={`border-0 shadow-lg hover:shadow-xl transition-all duration-300 ${
                office.isMain ? "ring-2 ring-blue-600" : ""
              }`}
            >
              <div className="relative">
                <img
                  src={office.image || "/placeholder.svg"}
                  alt={office.name}
                  className="w-full h-48 object-cover rounded-t-lg"
                />
                {office.isMain && (
                  <div className="absolute top-4 left-4 bg-blue-600 text-white px-3 py-1 rounded-full text-sm font-medium">
                    Main Office
                  </div>
                )}
              </div>

              <CardHeader>
                <CardTitle className="text-xl text-gray-900">{office.name}</CardTitle>
              </CardHeader>

              <CardContent className="space-y-4">
                <div className="flex items-start space-x-3">
                  <MapPin className="w-5 h-5 text-blue-600 mt-1 flex-shrink-0" />
                  <div>
                    <p className="text-gray-700">{office.address}</p>
                  </div>
                </div>

                <div className="flex items-center space-x-3">
                  <Phone className="w-5 h-5 text-blue-600 flex-shrink-0" />
                  <div>
                    <p className="text-gray-700">{office.phone}</p>
                  </div>
                </div>

                <div className="flex items-center space-x-3">
                  <Mail className="w-5 h-5 text-blue-600 flex-shrink-0" />
                  <div>
                    <p className="text-gray-700">{office.email}</p>
                  </div>
                </div>

                <div className="flex items-start space-x-3">
                  <Clock className="w-5 h-5 text-blue-600 mt-1 flex-shrink-0" />
                  <div>
                    <p className="text-gray-700 whitespace-pre-line text-sm">{office.hours}</p>
                  </div>
                </div>

                <div className="flex gap-2 pt-4">
                  <Button className="flex-1 bg-blue-600 hover:bg-blue-700">
                    <Navigation className="w-4 h-4 mr-2" />
                    Get Directions
                  </Button>
                  <Button variant="outline" className="flex-1 bg-transparent">
                    <Phone className="w-4 h-4 mr-2" />
                    Call Now
                  </Button>
                </div>
              </CardContent>
            </Card>
          ))}
        </div>

        {/* Map Section */}
        <div className="mt-16">
          <Card className="border-0 shadow-xl">
            <CardHeader className="text-center">
              <CardTitle className="text-2xl text-gray-900">Find Us on the Map</CardTitle>
              <p className="text-gray-600">Locate our offices and plan your visit</p>
            </CardHeader>
            <CardContent className="p-0">
              <div className="w-full h-96 bg-gray-200 rounded-b-lg flex items-center justify-center">
                <div className="text-center">
                  <MapPin className="w-16 h-16 text-gray-400 mx-auto mb-4" />
                  <p className="text-gray-600 mb-4">Interactive map will be loaded here</p>
                  <Button className="bg-blue-600 hover:bg-blue-700">View Full Map</Button>
                </div>
              </div>
            </CardContent>
          </Card>
        </div>
      </div>
    </section>
  )
}
