# Version-aware UI component inventory

Use this catalog before creating any UI. An inventory is not authorization to use every component or implement Post-MVP features. The mandatory rules and usage patterns are in [UI-GUIDELINES.md](UI-GUIDELINES.md).

## Mary UI 2.9.11

Inventory checked against [the tagged component source](https://github.com/robsontenorio/mary/tree/2.9.11/src/View/Components). Blade aliases normally use x-kebab-case names; check the package's registration and each component's exact constructor/slots and dependency requirements. Examples: x-input, x-table, x-image-library, x-choices, x-progress-radial. Mary UI is always the first-choice library.

| Group | Components |
| --- | --- |
| Layout/navigation | Main, Nav, Header, Menu, MenuItem, MenuSub, MenuTitle, MenuSeparator, Breadcrumbs, Drawer, Hr, Tabs, Tab, Steps, Step |
| Inputs/forms | Form, Input, Password, Pin, Textarea, Checkbox, Radio, Toggle, Select, SelectGroup, Choices, ChoicesOffline, Range, Tags, File, ImageLibrary, Colorpicker, DatePicker, DateTime, Editor, Signature, Group, Errors |
| Data/display | Card, Avatar, Badge, Icon, ListItem, Table, Pagination, Stat, Chart, Calendar, Carousel, ImageGallery, TimelineItem, Code, Markdown, Diff, Kbd, Rating |
| Interaction/feedback | Alert, Toast, Loading, Progress, ProgressRadial, Modal, Dropdown, Popover, Collapse, Accordion, Swap, ThemeToggle, Spotlight |

### Usage by phase

| Phase | Likely component choices |
| --- | --- |
| MVP-02 accounts | Card, Header, Form, Input, Password, Select, Errors, Button, Alert, Toast, Pin only if approved verification uses a PIN |
| MVP-03 taxonomy/admin | Main, Nav, Menu, Drawer, Breadcrumbs, Table, Pagination, Modal, Choices, Badge, Form |
| MVP-04 listings | Card, Form, File, ImageLibrary if needed, Select, Choices, Textarea, Range, Modal, Alert |
| MVP-05 discovery | Card, Badge, ImageGallery, Carousel, Choices, Drawer, Pagination, Loading, Collapse |
| MVP-06 catalog | Table, Card, Form, File, Badge, Modal, Stat |
| MVP-07 orders | Table, Card, Steps if justified, Badge, Form, Modal, Alert |
| MVP-08 finance | Table, Stat, Badge, Alert, Form, Modal; amounts calculated with exact server arithmetic |
| MVP-09 release | Shared navigation, metadata/layout and all relevant existing components |

Chart, calendar, editor, signature, advanced date/time controls, spotlight, ratings, color picker, theme toggle and other advanced UI are optional and only used for approved, justified requirements. Never add mock features simply to exercise a component.

## daisyUI 5

The public component catalog is grouped below; some names are variants or CSS utilities rather than standalone files. Validate availability against the locked 5.8.3 release and [tagged source](https://github.com/saadeghi/daisyui/tree/v5.8.3/packages/daisyui/src/components). The public docs may describe newer releases. Mary implementations take priority when available.

| Group | Components / primitives |
| --- | --- |
| Actions | Button, Dropdown, FAB / Speed Dial, Modal, Swap, Theme Controller |
| Data display | Accordion, Avatar, Aura, Badge, Card, Carousel, Chat Bubble, Collapse, Countdown, Diff, Hover 3D, Hover Gallery, Kbd, List, Stat, Status, Table, Text Rotate, Timeline |
| Navigation | Breadcrumbs, Dock, Link, Megamenu, Menu, Navbar, Pagination, Steps, Tabs |
| Feedback | Alert, Loading, Progress, Radial Progress, Skeleton, Toast, Tooltip |
| Inputs | Calendar, Checkbox, Fieldset, File Input, Filter, Input, Label, OTP, Radio, Range, Rating, Select, Textarea, Toggle, Validator |
| Layout | Divider, Drawer, Footer, Hero, Indicator, Join, Mask, Stack |
| Mockups | Browser Mockup, Code Mockup, Phone Mockup, Window Mockup |

Use daisyUI semantic classes and theme tokens for all appropriate controls. Particularly useful missing primitives include Skeleton, Footer, Hero, Indicator, Join, Dock (only if navigation requirements justify it), and accessible responsive layout utilities. Do not implement chat, ratings, advanced animations, dark-mode switching or mockup screens as unapproved MVP features.

## Livewire 4 reference

See the [capability matrix](UI-GUIDELINES.md#3-livewire-4-usage), [official v4 docs](https://livewire.laravel.com/docs/4.x/components), and [tagged feature source](https://github.com/livewire/livewire/tree/v4.4.11/src/Features). The version-matched API and actual product requirements override generic examples.

Review these inventories when dependency versions change; preserve package locks, document additions/removals, and verify CI.
