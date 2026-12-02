import "./app.css";
import type { ComponentType, ReactNode } from "react";
import { createInertiaApp } from "@inertiajs/react";
import { createRoot } from "react-dom/client";
import { ThemeProvider } from "@/context/ThemeContext";
import { AuthProvider } from "@/context/AuthContext";
import { TicketProvider } from "@/context/TicketContext";

type PageComponent = ComponentType & {
  layout?: (page: ReactNode) => ReactNode;
};

createInertiaApp({
  resolve: (name) => {
    const pages = import.meta.glob<{ default: PageComponent }>("./pages/**/*.tsx", {
      eager: true,
    });
    const pageModule = pages[`./pages/${name}.tsx`];

    if (pageModule?.default && !pageModule.default.layout) {
      pageModule.default.layout = (page: ReactNode) => (
        <ThemeProvider>
          <AuthProvider>
            <TicketProvider>{page}</TicketProvider>
          </AuthProvider>
        </ThemeProvider>
      );
    }

    return pageModule;
  },
  setup({ el, App, props }) {
    if (!el) return;
    createRoot(el).render(<App {...props} />);
  },
});
