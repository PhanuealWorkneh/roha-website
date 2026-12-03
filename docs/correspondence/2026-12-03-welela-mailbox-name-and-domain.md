# DRAFT — not sent

- **To:** Welela (Roha Medical Campus)
- **From:** Phanueal Workneh, Malefia Creative Solutions
- **Drafted:** 3 December 2026
- **Status:** Archived draft, to send when ready

---

**Subject:** Roha Website Mailer – working; two small requests for the comms@ mailbox

Dear Welela,

Good news: the website mailer is now working. We tested it on our development site, and form notifications are sent from comms@rohamedicalcampus.com through Microsoft 365, using the setup Optimum ICT configured. The client secret is stored encrypted on the website and is never shown in the admin panel.

Before we set it up on the live website, there are two things that can only be changed in Microsoft 365. Could you please pass them to Optimum ICT?

**1. Sender name: "RMC Comms" → "Roha Health Comms"**

Recipients currently see the sender as "RMC Comms". The website can't change this, because Microsoft 365 always uses the shared mailbox's display name. Could Optimum ICT please change the display name of comms@rohamedicalcampus.com to **Roha Health Comms**? This will also change the name on emails staff send from this mailbox.

**2. Optional: sending from comms@roha.health instead of comms@rohamedicalcampus.com**

Since roha.health is now the primary domain, the website emails could come from comms@roha.health. The current address works well and passes email security checks, so this is about matching the brand, not fixing a problem. If Roha would like the change, Optimum ICT would need to:

1. Add roha.health as a domain in Roha's Microsoft 365, with its email DNS records (SPF, DKIM, DMARC, and MX if the address should receive email).
2. Make comms@roha.health the shared mailbox's primary address, keeping comms@rohamedicalcampus.com as an alias so nothing sent to the old address is lost.
3. Confirm that the Roha Website Mailer application's restriction still covers the mailbox after the change.

Once that's done, we'll update one setting on the website. If the notification addresses (for example join@rohamedicalcampus.com) are also moving to roha.health, please let us know and we'll update those at the same time.

**For your records:** the client secret expires on **1 December 2028**. Before then, Optimum ICT will need to issue a new one and we'll need to update the website, or form emails will stop.

Kind regards,

Phanueal Workneh
Malefia Creative Solutions
Web consultants to Roha Medical Campus
