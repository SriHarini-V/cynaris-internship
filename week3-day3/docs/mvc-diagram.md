flowchart TD
    A[User] --> B[Route]
    B --> C[Controller]
    C --> D[Model]
    D --> E[(Database)]
    D --> C
    C --> F[View]
    F --> A