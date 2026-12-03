---
title: "Laravel went polyglot. I'm staying put (for now)."
description: "In two days Laravel became a PHP, Rust and Go framework. I ran my own client work through the announcements: why I'm not migrating anything, where Rust and Go do make sense, and why Converse is the launch I actually care about."
cover: "/img/articles/2026-12-02-laravel-went-polyglot-im-staying-put-for-now/cover.jpg"
---

![The Laravel logo on a red background, with a single line that splits into three paths](/img/articles/2026-12-02-laravel-went-polyglot-im-staying-put-for-now/cover.webp)

On Tuesday morning I was a Laravel developer. By Wednesday night, Laravel was a PHP framework, a Rust framework and a Go framework, and my timeline was arguing about whether PHP had a future.

I have built on Laravel since version 4.2. My studio lives on it: business tools, CRMs and client platforms for Swiss SMEs and associations, mostly with Livewire. So I did what I usually do when the ground moves. I stopped scrolling and started sorting arguments into two piles.

This is where I landed. Short version: I am not migrating anything, I am not panicking, and the announcement I care most about is not the one everybody is talking about.

## What actually shipped

Two days, a lot of launches. The ones that matter for this post:

| Date | What | Status |
| --- | --- | --- |
| 1 Dec 2026 | [Laravel Rust](https://laravel.com/blog/introducing-laravel-for-rust), a full-stack framework built on Axum, Tokio and SQLx | First beta, 0.1.0 |
| 1 Dec 2026 | [Laravel Cloud for Rails, Django and Go](https://laravel.com/blog/laravel-rust-and-laravel-cloud-for-every-framework) | Live |
| 1 Dec 2026 | [Converse and Agent Kit](https://laravel.com/blog/introducing-laravel-converse-and-agent-kit) for Laravel PHP | Released, PHP 8.4 |
| 2 Dec 2026 | [Laravel Go](https://laravel.com/blog/introducing-laravel-for-go), same idea on Go's `net/http` | First beta |

Alongside it, Taylor Otwell published [a letter to the community](https://laravel.com/blog/a-letter-to-the-laravel-community). His argument: Laravel was designed to make hand-written code pleasant, and humans are writing less code by hand. So Laravel becomes a philosophy, and the language becomes an implementation detail. He built the Rust version in two months with cloud agents, and says he curated every API himself.

He also promises that Laravel PHP is not entering maintenance mode. I believe he means it. I also think the only proof is the commit history twelve months from now.

## The 18x number

The headline was 18 times the throughput of Laravel PHP: 1,774 requests per second against 97, in Laravel's own benchmark. The PHP side was not a strawman either. It ran on Octane with FrankenPHP.

Two things made me slow down.

First, throughput is not speed. Claudio Dekker put it well in a thread on X: if 35 ms of a 40 ms request is spent waiting on Postgres, Rust can save you 5 ms at most. Nobody feels that. What changes is concurrency. A PHP worker is stuck while it waits on the database, and an async runtime serves other requests in the meantime. The win is server density and behaviour under load, not a faster app.

Second, the number says more about Laravel PHP than about PHP. Within a day, [Zhan added Symfony on Swoole to Laravel's benchmark repository](https://x.com/ihxnnxs/status/2127921376707166231). An [independent rerun by Rapira](https://rapira.rs/blog/laravel-rust-benchmark/) found that this PHP setup matched Laravel Rust up to the 2,000 requests per second ceiling of the test script.

So the honest reading is narrower than the tweet. Laravel Rust is much faster than Laravel PHP on that workload. It does not follow that PHP was the bottleneck.

There is a cost on the other side too. [Laravel's own data](https://news.sulat.com/2026/12/02/laravel-rust-guide/) shows a median cold build of 3 minutes 1 second for Rust on Cloud, against 27 seconds for PHP.

## If agents write everything, why a framework at all?

Tobias Petry asked the uncomfortable question. For months we have been told that agents can write anything, in any language, from scratch. So why would anyone need a Laravel port?

The best answer in the thread came from Aaron Francis: a framework is an intelligence cache. You can spend tokens reinventing the ORM, the queue and the auth layer, or you can start from one that thousands of people have already debugged.

I would add three things from the maintenance side of the fence.

- **The glue is where the bugs live.** Sessions, CSRF, permissions, password resets. A crate gives you the parts. A framework gives you the wiring, reviewed by many eyes and patched by someone else.
- **Conventions help agents even more than humans.** An agent that knows the Laravel way produces predictable code. Without conventions, every project becomes a one-off architecture nobody can audit.
- **Generating an app is easy. Keeping it alive for five years is not.** I maintain dozens of client applications. Their value comes from the fact that they all look alike.

The "no dependencies, the AI rewrites everything" story mostly comes from people who ship demos. People who do maintenance tell a different one.

## I ran my own client work through it

Theory is cheap, so I took three real projects from my portfolio and asked the same question each time: would Laravel Rust or Go have been the better choice?

**A business management platform.** Forms, lists, access rights, PDFs, a few dozen users. Response time is dominated by the database, and the load is nowhere near saturating a PHP server. Nothing a user would notice. Against that: a full rewrite, years of business rules to re-validate, and no client budget for a change that alters nothing on screen.

**An internal management tool.** Same profile, same answer.

**An online shop for a watch brand that sells limited series.** This one made me think. Quiet traffic most of the year, then thousands of people arriving in the same second. That is exactly the concurrency case. But when a drop goes wrong, what breaks is stock contention in the database and the payment provider. Rust fixes neither. Full-page caching, a waiting room, atomic stock reservation and a bigger server for one day solve it for a fraction of the cost. And launch day for a luxury brand is the last place to try a framework that is two days old.

Three projects, three times no. Not because the new frameworks are bad, but because none of my clients has the problem they solve.

There is also a detail that matters a lot to me: both starters are built around Inertia with a JavaScript frontend. There is no Livewire. My stack, my open-source packages and my CMS all stay on the PHP side.

## Where Rust and Go do make sense

I don't want to be the developer who dismisses a tool because it doesn't fit his week. There are cases where PHP hits a structural limit, and these frameworks answer them properly.

- **Many long-lived connections at once.** Real-time features, WebSockets, streaming, and above all apps that relay calls to AI APIs. A request waiting 30 seconds for a model blocks an entire PHP worker.
- **CPU-heavy work.** Parsing large files, bulk imports and exports, media processing.
- **Constrained hardware and simple distribution.** One binary, no interpreter. Good for a small VPS, a Raspberry Pi, or software installed at a client's site.
- **Long-running processes.** Workers, schedulers and the durable workflows both frameworks ship with.
- **A large infrastructure bill.** When you pay for dozens of servers, density becomes a real argument.

Between the two, Go looks like the more pragmatic pick for someone coming from PHP. It is small, easy to read when an agent wrote the code, and it compiles almost instantly. Rust keeps the edge on raw performance and type safety. For a side project, I would not feel the difference.

Simon Hamp raised a different case: native apps. His team got [SuperNative](https://laravel-news.com/nativephp-v4-supernative), which renders Blade as real SwiftUI and Jetpack Compose views, running on both new frameworks within 24 hours. Shipping an interpreter inside a mobile app is expensive, so a compiled Laravel is a real opening there. I write Swift and Kotlin by hand for my own apps, so I am watching that one with mixed feelings.

## The business underneath

Read the announcements together and a pattern shows. Laravel Rust runs on Laravel Cloud as a first-party framework, with managed queues and scale to zero. The benchmark was run on Laravel Cloud. And on the same day, Cloud opened to Rails, Django and Go.

The framework is free. Hosting is the product. A company with venture funding needs a market bigger than PHP, and "the language is an implementation detail" is exactly the sentence a multi-language platform needs.

I don't say this as a criticism. The letter can be sincere and the strategy can be commercial at the same time. But it changes how I read the word "gift".

It also explains why I feel less concerned than my timeline. My offer is the opposite of a platform play: code the client owns, hosted in Switzerland, on servers I can name. A single binary deploys very well without anybody's cloud.

One honest worry remains. Three codebases is a lot of surface for a small team, even with agents. The real question is no longer whether these frameworks exist, but which of them will still be cared for in two years.

## The announcement I actually care about

While everybody argued about Rust, Laravel PHP got two new tools on the same day.

[Converse](https://laravel-news.com/laravel-converse-agent-kit) is a first-party package that puts an agent in Slack, Telegram, GitHub or your own web pages, through one API. It stores conversations in your database, can pause a tool call until a human approves it, and can run a prompt on a schedule. Agent Kit is a starter kit that wires Converse together with the AI SDK, Laravel MCP and Boost.

This is the part that touches my clients. A CRM you can ask about open tickets from your phone. An internal tool that prepares an action and waits for a human to approve it. That is a service I can sell next month, on the stack I already run.

It is not perfect for me. The web chat components are React and Vue, with no mention of Livewire. Bots only answer while a queue worker runs. It needs PHP 8.4. And I have not yet found how a Telegram or Slack account maps to a user of the application, which is the first thing I will check before building anything serious.

## My two piles

Here is the sorting, for a one-person studio that builds business tools.

**For spending time on Laravel Rust or Go now**

- I talk about Laravel in public. An opinion based on a real test is worth more than one based on tweets.
- My side projects fit: real-time features, self-hosted tools, single binaries.
- The entry cost has collapsed. Every new app ships with agent instructions and skills. One evening is enough to form a view.
- It is cheap insurance if the PHP ecosystem slows down in three years.

**Against**

- My clients don't have the problem these frameworks solve.
- My assets are in PHP: a CMS, Livewire packages, fifteen years of reusable code.
- These are betas a few days old, with APIs that will move.
- The pressure on small studios comes from AI changing what clients ask for. A new language brings in no new project.
- A new toy is the most comfortable way to avoid harder work, like finding the next client.

## What I am doing

Nothing changes for client work. Laravel PHP and Livewire stay my default, and I will say so plainly to any client who asks.

I will give Laravel Go one evening on a small personal project, then write up what I find. One evening, not a month.

I will spend real time on Converse, starting with my own CRM.

And I will check back in a year. Not on the benchmarks, but on the commit history of all three frameworks. That will tell us what "Laravel forever" means in practice.

## Sources

- [A letter to the Laravel community](https://laravel.com/blog/a-letter-to-the-laravel-community), Taylor Otwell, 1 Dec 2026
- [Introducing Laravel Rust](https://laravel.com/blog/introducing-laravel-for-rust), Laravel, 1 Dec 2026
- [Introducing Laravel Go](https://laravel.com/blog/introducing-laravel-for-go), Laravel, 2 Dec 2026
- [Laravel Rust and Cloud for Rails, Django, Go and more](https://laravel.com/blog/laravel-rust-and-laravel-cloud-for-every-framework), Laravel
- [Introducing Laravel Converse and Agent Kit](https://laravel.com/blog/introducing-laravel-converse-and-agent-kit), Laravel
- [Laravel Converse and Agent Kit for Chat Bots and AI Agents](https://laravel-news.com/laravel-converse-agent-kit), Laravel News
- [Laravel rewrote itself in Rust. But was PHP ever the problem?](https://x.com/ihxnnxs/status/2127921376707166231), Zhan
- [Laravel Rust vs PHP: is PHP the bottleneck?](https://rapira.rs/blog/laravel-rust-benchmark/), Rapira
- [A hands-on guide to Laravel Rust](https://news.sulat.com/2026/12/02/laravel-rust-guide/), Sulat
- [NativePHP v4: Build Native iOS and Android UI in Blade](https://laravel-news.com/nativephp-v4-supernative), Laravel News
- Threads on X by Tobias Petry, Claudio Dekker, Aaron Francis and Simon Hamp, 1 to 3 Dec 2026
