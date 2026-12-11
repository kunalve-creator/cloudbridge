# Saltline Dholera: WordPress theme

Upload `saltline-dholera.zip` to any WordPress site (Hostinger or other). No plugins or API needed.

## Install on Hostinger with a temporary domain

1. hPanel → Websites → Add website → WordPress → choose "Use a temporary domain". Finish the installer.
2. Open the WordPress dashboard (wp-admin) → Appearance → Themes → Add New Theme → Upload Theme.
3. Choose `saltline-dholera.zip` → Install Now → Activate.
4. Settings → Reading → "Your homepage displays": Your latest posts (the default). The theme draws the whole one-page site.

## Make it yours

- **Brand and contacts:** Appearance → Customize → Business details (brand, phone, WhatsApp number, email, office).
- **Plots:** dashboard → Plots. Eight sample plots, marked "(sample)", are created on activation; edit or delete them.
  Each plot has type, zone and TP scheme, size, rate, a short description and its position on the map
  (0 to 1 across and down; the Activation Area is about 0.47–0.60 across, 0.45–0.66 down).
- **Photos:** set the plot's Main photo (right-hand box), and add more with "Choose photos". The first photo is the list thumbnail; all show in the gallery.
- "Sample" notes on the page disappear once no plot title contains "(sample)", and the contact placeholder note disappears once you set your own email.

## Leads: track enquiries and partners (version 1.4.0)

- Every enquiry sent from the website form is saved under **Leads** in the dashboard, emailed to the site's admin email, and given a reference number that the visitor sees.
- Each lead has a stage: New, Contacted, Site visit, Negotiation, Token paid, Registered or Lost, plus deal value and brokerage.
- **Add a partner:** Users → Add New → role **Partner**. Open a lead and choose them under **Assigned to**.
- A partner sees only the leads assigned to them. They can update the stage, add notes and add new leads (phone calls, WhatsApp, walk-ins), but cannot delete or reassign leads, or see plots, settings or other partners' leads.
- Every change is written to the lead's **Activity log** with the person's name and the time. The log cannot be edited.
- The dashboard home shows leads by stage and how many open leads have had no activity for 3 days.
- Phone calls and direct WhatsApp chats are not captured automatically; add them with **Leads → Add lead**.
- To receive the emails reliably on Hostinger, set up SMTP (for example the WP Mail SMTP plugin with a Hostinger mailbox).
