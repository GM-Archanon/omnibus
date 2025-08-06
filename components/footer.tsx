import Link from "next/link"
import Image from "next/image"

export function Footer() {
  return (
    <footer className="bg-gray-900 text-white">
      <div className="container mx-auto px-4 py-12">
        <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
          {/* Company Info */}
          <div>
            <div className="mb-6">
              <Image
                src="/omnibus-logo.jpg"
                alt="Omnibus Logo"
                width={150}
                height={45}
                className="h-10 w-auto brightness-0 invert"
              />
            </div>
            <p className="text-gray-300 mb-4">
              Building communities, creating value, and transforming the Philippine real estate landscape through
              innovation and excellence.
            </p>
            <p className="text-sm text-gray-400">© 2024 Omnibus Real Estate. All rights reserved.</p>
          </div>

          {/* Quick Links */}
          <div>
            <h3 className="text-lg font-semibold mb-4">Quick Links</h3>
            <ul className="space-y-2">
              <li>
                <Link href="/" className="text-gray-300 hover:text-white transition-colors">
                  Home
                </Link>
              </li>
              <li>
                <Link href="/properties" className="text-gray-300 hover:text-white transition-colors">
                  Properties
                </Link>
              </li>
              <li>
                <Link href="/about" className="text-gray-300 hover:text-white transition-colors">
                  About Us
                </Link>
              </li>
            </ul>
          </div>

          {/* Developments */}
          <div>
            <h3 className="text-lg font-semibold mb-4">Our Developments</h3>
            <ul className="space-y-2 text-gray-300">
              <li>Vista Estates</li>
              <li>Premium Residences</li>
              <li>Mixed-Use Communities</li>
              <li>Township Developments</li>
            </ul>
          </div>
        </div>
      </div>
    </footer>
  )
}
