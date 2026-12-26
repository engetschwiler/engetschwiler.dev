---
title: "Everyone is talking about Blood. I'm keeping my stack."
description: "A new systems language is all over my feed. I read the tests behind the headlines, compared it with Laravel PHP, Go and Rust for the projects I actually build, and wrote down how I digest this kind of hype."
cover: "/img/articles/2026-12-26-everyone-is-talking-about-blood-im-keeping-my-stack/cover.jpg"
---

![A red drop sending dashed ripples across a dark grid, while a stack of four white slabs stays perfectly still](/img/articles/2026-12-26-everyone-is-talking-about-blood-im-keeping-my-stack/cover.webp)

At the beginning of December I wrote that [Laravel had gone polyglot and I was staying put](/articles/2026/12/02/laravel-went-polyglot-im-staying-put-for-now). I thought that would settle the language question until spring. It lasted about three weeks.

Now it's Blood. A new systems language, a launch video that seems to be everywhere, and a feed full of people explaining that Rust has had its day. Someone has already written a whole web browser in it.

I like new tools, which is exactly why I don't trust myself around them. So I read the documentation, the independent tests and the angry comments, and asked the only question that pays my bills: would this change anything about what I build?

Short answer: no. The longer answer is more interesting, because Blood says something about how software gets made now, and about how hype gets made too.

## What Blood actually is

[Blood](https://github.com/anomalyco/blood) is a systems language from Anomaly, the company behind OpenCode. It compiles to native code and WebAssembly, has no garbage collector, and checks memory ownership at compile time. That puts it squarely on Rust's turf, minus the lifetime annotations.

Two ideas in it are good, whatever happens to the language.

- **Functions declare what they touch.** If a function needs the file system or the network, its signature says so and the compiler enforces it. When an agent writes half the code, I'd love to have that everywhere.
- **Checking is almost instant.** On a million-line project, Anomaly reports 0.08 seconds to check a one-line edit, against 0.5 for Rust.

The repository opened on 12 December and the big launch came ten days later. The project calls itself early pre-alpha and tells you not to use it in production. I appreciate the honesty. I'm less sure everyone sharing the video read that far.

## The numbers, once you read past the headline

"Faster than Rust" is the line that travels. Here is what sits underneath it.

| Claim | What the tests show |
| --- | --- |
| Fast feedback | True for checking. For an actual build after the same edit, Anomaly's own figures, from an earlier build of Blood, give 9.5 s for Blood and 0.7 s for Rust ([Sulat](https://news.sulat.com/2026/12/23/blood-compiler/)) |
| Search faster than ripgrep | Twice as fast on a 472 MB log. On a 50 MB log, ripgrep wins by almost the same margin ([Bitdoze](https://www.bitdoze.com/blood-programming-language/)) |
| Smaller WebAssembly | 25 to 27% smaller than Rust after gzip, on Anomaly's own benchmark |
| Memory safety | The project's security page admits the checker "still accepts some unsafe programs" |
| A browser that crushes Chrome | About 3.4 times faster on a 933-page crawl. On 26 real sites, 16.3 s against 17.5 s, though with far less memory ([Sulat](https://news.sulat.com/2026/12/26/blood-browser/)) |

Nobody is lying here. Each headline is true somewhere. The trouble is that "somewhere" is rarely where I work.

My favourite data point comes from Charlie Marsh, who [rewrote a Python parser in Blood](https://daily.dev/posts/blood-a-pre-alpha-systems-language-checks-ownership-without-lifetime-parameters-bmpyugyt9) and got about 1.5x. He then rewrote that version in Rust, and it came out 2x faster. A second look at the problem was worth more than the language.

## Laravel PHP, Go, Rust, Blood: where each one fits

Laravel Go and Laravel Rust arrived with their own spectacular figure, the famous 18x. I said then that it told us more about the PHP setup being tested than about the limits of PHP. Blood is the same conversation with the volume turned up.

| | Where it makes sense | What it costs a studio like mine | My call |
| --- | --- | --- | --- |
| **Laravel PHP** | Business apps, CRMs, back offices, shops | Almost nothing: I know it, and so does whoever might take over | Default |
| **Laravel Go** | Many connections, small services, simple deployment | A second ecosystem to maintain | The first one I'd reach for |
| **Laravel Rust** | Heavy computation, constrained hardware, huge server bills | A steep learning curve, for problems my clients don't have | Only with a measured need |
| **Blood** | Experiments, small command-line tools | Everything can change before 1.0, and the cryptography is unaudited | One evening, for fun |

Now the same exercise from the other side, starting from the work.

| What I build | What usually hurts | What I use |
| --- | --- | --- |
| Client platforms and internal tools | Unclear rules, messy data, changing needs | Laravel and Livewire |
| Mac and iPhone apps | Feeling at home on the system | Swift |
| Android apps | Same thing, different system | Kotlin |
| Screenshots and PDFs | Matching what people see in Chrome | Chromium |
| A small tool for myself | Finishing it | Go, or whatever gets it done |

Read the middle column again. A faster language doesn't fix a single line of it. When a client app is slow, I look at the queries first, then the missing index, then the thing I load forty times in a loop. The runtime comes a long way down that list.

There's also the matter of the phone call. A client who trusts me with their business tool expects it to be running in five years, possibly without me. I can defend Laravel in that meeting. I can't defend a language that was two weeks old when I picked it.

## What AI changes in all this

A few years ago, a framework in three languages or a browser engine written from scratch would have been the work of large teams over many years. Now they land in the same month. AI isn't the only reason, but it has changed the price of trying.

**Switching language got cheap.** Sulat gave [six AI models a fast Rust library](https://news.sulat.com/2026/12/23/blood-compiler/) and asked for a Blood version. Two of the six beat the original. Then came the part that didn't make the headlines: one of the winners, translated back to Rust, ran at about the same speed. The author's Go port also beat the Rust original, by around 1.2x. The gain came largely from the redesign.

**Owning code didn't get cheap.** An agent can port my app over a weekend. It won't answer the phone when an invoice is wrong, and it won't remember why we rounded that amount in 2023. Writing was never the expensive part of a client project. Understanding was, and it still is.

**The feedback loop became a language feature.** An agent writes, checks, reads the error and tries again, dozens of times. A check that takes a tenth of a second changes that rhythm completely. I think this is Blood's real contribution, and I hope others copy it. Strict types and fast tests give me part of the same benefit in PHP today.

**Familiar code has a new advantage.** Models have seen years of Laravel and very little Blood, which is why Blood ships with a skill file to teach them. Boring, well-documented conventions used to help the next developer. Now they help the agent as well.

**Hype got faster too.** The same tools that produce a compiler produce the demo, the benchmark, the thread and the forty rewrites that follow. The volume of excitement used to tell you roughly how many people had tried something. It doesn't any more.

## How I digest the hype

Ignoring it isn't an option. Part of my job is knowing what's coming, and some of it does turn out to matter. So I try to have a routine, because willpower doesn't work on me.

1. **Name the problem first.** If I can't say which of my projects has the problem, it's entertainment. Entertainment is fine, as long as it isn't billed.
2. **Read the limitations page before the homepage.** The sentence that decides everything is usually there, in small print.
3. **Look for the test where it loses.** If I can't find one, nobody has really tested it yet.
4. **Give it one evening.** Something small, with an end. An evening teaches me more than a week of threads.
5. **Steal the idea, leave the tool.** Declared permissions and instant checks are worth thinking about in any language.
6. **Put a date in the calendar.** Most hype doesn't survive being looked at again in six months. What does deserves a proper look.

The last one helps most. "Not now, June" is much easier to live with than "no", and it quiets the small voice saying everyone else is already ahead. Mostly, everyone else is watching the same video.

## What would change my mind

I'll look at Blood again in June 2027. By then I'd like to see three things: an independent security audit, a version that promises not to break everything, and a few products built by people with no link to Anomaly that have been running for months.

If they're there, I'll happily write the article that contradicts this one. Rust was young once too, and plenty of sensible people waited.

Until then, one evening and one tiny command-line tool. On Monday I'm back in Laravel, where a client is waiting for something that has nothing to do with compilers.

## Sources

- [Blood on GitHub](https://github.com/anomalyco/blood)
- [Blood language tested: six AI models, benchmarks and games](https://news.sulat.com/2026/12/23/blood-compiler/), Sulat, 23 December 2026
- [Blood Browser tested against headless Chrome](https://news.sulat.com/2026/12/26/blood-browser/), Sulat, 26 December 2026
- [Blood programming language: a first hands-on look](https://www.bitdoze.com/blood-programming-language/), Bitdoze
- [The Blood programming language](https://news.ycombinator.com/item?id=51013015), Hacker News discussion
- [Laravel went polyglot. I'm staying put (for now).](/articles/2026/12/02/laravel-went-polyglot-im-staying-put-for-now), my earlier article
