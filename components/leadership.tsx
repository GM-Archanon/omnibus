import { Card, CardContent } from "@/components/ui/card"
import { Linkedin, Mail } from "lucide-react"

export function Leadership() {
  const leaders = [
    {
      name: "Roberto Santos",
      position: "Chief Executive Officer",
      image: "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=300&h=300",
      bio: "With over 20 years in real estate development, Roberto leads our vision of creating sustainable communities across the Philippines.",
    },
    {
      name: "Maria Gonzales",
      position: "Chief Operating Officer",
      image: "https://images.unsplash.com/photo-1494790108755-74b967c1c6b?auto=format&fit=crop&w=300&h=300",
      bio: "Maria oversees all operational aspects of our developments, ensuring quality and timely delivery of every project.",
    },
    {
      name: "Juan Dela Cruz",
      position: "Head of Sales & Marketing",
      image: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=300&h=300",
      bio: "Juan leads our sales team with a customer-first approach, helping thousands of families find their dream homes.",
    },
    {
      name: "Lisa Chen",
      position: "Chief Financial Officer",
      image: "https://images.unsplash.com/photo-1438761681033-6461ffad8d80?auto=format&fit=crop&w=300&h=300",
      bio: "Lisa manages our financial strategy and ensures sustainable growth while maintaining affordable pricing for our customers.",
    },
  ]

  return (
    <section className="py-16 bg-gray-50">
      <div className="container mx-auto px-4">
        <div className="text-center mb-12">
          <h2 className="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Our Leadership Team</h2>
          <p className="text-lg text-gray-600 max-w-2xl mx-auto">
            Meet the experienced professionals who guide our company's vision and operations
          </p>
        </div>

        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
          {leaders.map((leader, index) => (
            <Card key={index} className="border-0 shadow-lg hover:shadow-xl transition-shadow duration-300">
              <CardContent className="p-6 text-center">
                <img
                  src={leader.image || "/placeholder.svg"}
                  alt={leader.name}
                  className="w-24 h-24 rounded-full object-cover mx-auto mb-4"
                />
                <h3 className="text-xl font-bold text-gray-900 mb-2">{leader.name}</h3>
                <div className="text-blue-600 font-medium mb-4">{leader.position}</div>
                <p className="text-gray-600 text-sm mb-4">{leader.bio}</p>
                <div className="flex justify-center space-x-3">
                  <button className="w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center hover:bg-blue-700 transition-colors">
                    <Linkedin className="w-4 h-4" />
                  </button>
                  <button className="w-8 h-8 bg-gray-600 text-white rounded-full flex items-center justify-center hover:bg-gray-700 transition-colors">
                    <Mail className="w-4 h-4" />
                  </button>
                </div>
              </CardContent>
            </Card>
          ))}
        </div>
      </div>
    </section>
  )
}
