# Taste

## Code Changes

- When a bug involves a shared/reusable component (e.g. `x-form.*` Blade components), fix it at the call site in the view rather than editing the component itself ("do not change component"). Confidence: 0.6
