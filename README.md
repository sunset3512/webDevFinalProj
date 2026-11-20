# Outfit Selector

Outfit Selector is a digital closet and outfit builder inspired by the wardrobe planner in *Clueless*. The goal is to let users upload photos of their clothes, organize them by category and tags, and try different combinations on an illustrated model.

The main page will show the model on the left and the closet on the right. Users will be able to drag a clothing item from the closet onto the model to build an outfit. Category tabs and filters will help users find pieces, such as black skirts or long-sleeve shirts. We also plan to let users save and revisit outfits.

## Technologies

- **HTML and CSS** for the two-panel layout, closet cards, and clothing layers on the model.
- **JavaScript** for drag-and-drop, updating the outfit preview, and refreshing closet results with Fetch.
- **PHP** for rendering the page, handling photo uploads, and returning closet data.
- **MariaDB** for garment categories, tags, and saved outfits.

## Repository layout

This is the layout. Files will be added as each feature is developed.

| Path | Purpose                                                     |
| --- |-------------------------------------------------------------|
| `README.md` | Project overview, file structure, and team responsibilities. |
| `database/schema.sql` | Creates the shared database tables                          |
| `app/db.php` | PHP connection to MariaDB.                            |
| `app/views/outfit-builder.php` | Left panel with the model and clothing drop area.           |
| `app/views/closet.php` | Right panel with category tabs, filters, and clothing cards. |
| `public/index.php` | Main page that brings both panels together.                 |
| `public/assets/css/style.css` | layout, responsive styles, and outfit preview styling.      |
| `public/assets/js/closet.js` | Handles closet tabs, filters, and clothing cards.           |
| `public/assets/js/outfit-builder.js` | Handles drag-and-drop and updates the model preview                 |
| `public/assets/images/model/` | Original model artwork.                                     |
| `public/assets/images/sample-clothes/` | Sample garment images                                       |

## Team focus

| Team member |  focus |
| --- | --- |
| **Isabelle** | Design the main page and the two-panel layout, develop the visual style, and explore options for user profiles and sign-in. |
| **Kyla** | Design the MariaDB schema for clothing categories and tags, organize uploaded items into the right closet sections, and build the category and tag filters. |
| **Chloe** | Build the photo upload flow and the drag-and-drop outfit builder, and explore background removal for clothing photos. |

Each clothing card provides the closet and builder with a garment ID, a category, and an image URL. This lets both panels start with the same sample clothes while the upload and database features are in development.
