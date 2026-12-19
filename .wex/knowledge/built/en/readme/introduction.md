`symfony-remote-ai` declares the AI providers of a Symfony app — OpenAI and the services speaking its api, Anthropic, Ollama, TabPFN, TypeSafe — as remotes of `symfony-remote`, each a client of `wexample/php-remote-ai`: what a discovery asks which models there are.

Each provider is a client declared through `symfony-remote`, so `remote:status` checks it: unconfigured while its url or its key is missing, otherwise up or down from one request.
