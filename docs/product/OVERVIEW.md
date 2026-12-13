# Bazar — product overview

Source: approved product direction and proposal v2.0 (functional sections 1–5). This repository records implementation requirements, not the commercial contract.

## Purpose

Provide a responsive web platform for Afghanistan that connects buyers, ad publishers, service providers and independent sellers. There are two separate flows:

- **Classifieds:** a user publishes a listing; visitors find it and contact the advertiser directly. The underlying transaction occurs outside Bazar.
- **Marketplace:** approved sellers publish products; customers place single-shop orders and pay online using the selected provider. Sellers fulfill orders, while administrators record commission and manual settlements.

Revenue: paid listing publication for selected categories, paid listing promotion and a basic sales commission.

## Roles

| Role | Main capabilities |
| --- | --- |
| Visitor | Browse/search public listings, products and shops |
| Registered user | Profile, own listings, favorites, orders, seller application |
| Approved seller | Own shop, products, inventory, orders and financial report |
| Administrator | Users, sellers, categories, locations, moderation, orders, payments, settings and support |

No organization/team roles in MVP. A seller can access only its own shop and business data; a user can access only their own private records. Public content must be explicitly published or active.

## Localization and scope

Dari, Pashto and English UI; RTL/LTR support. Afghanistan's provinces (wilayat), cities and areas. Supported currencies (candidate AFN and USD) and a single payment gateway require owner approval. Do not translate free-form user content automatically. No exchange-rate conversion.

The MVP is a web modular monolith, not a native app, messaging platform or complex marketplace. See [MVP requirements](MVP.md) and [deferred backlog](POST-MVP.md).
