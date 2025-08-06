import { PropertyDetail } from "@/components/property-detail";
import { PropertyGallery } from "@/components/property-gallery";
import { PropertyAmenities } from "@/components/property-amenities";
import { PropertyLocation } from "@/components/property-location";
import { SimilarProperties } from "@/components/similar-properties";
import { notFound } from "next/navigation";

interface PropertyPageProps {
  params: {
    slug: string;
  };
}

export default async function PropertyPage({ params }: PropertyPageProps) {
  const slug = params.slug;

  // Make sure this URL is correct for your actual backend location
  const response = await fetch(
    `${process.env.NEXT_PUBLIC_API_BASE_URL}/properties.php?slug=${slug}`,
    { cache: "no-store" } // Ensures dynamic fetch at runtime
  );

  if (!response.ok) {
    return notFound();
  }

  const property = await response.json();

  if (!property || Object.keys(property).length === 0) {
    return notFound();
  }

  return (
    <main className="min-h-screen">
      <PropertyDetail property={property} />
      <PropertyGallery property={property} />
      <PropertyAmenities property={property} />
      <PropertyLocation property={property} />
      <SimilarProperties currentProperty={property} />
    </main>
  );
}
