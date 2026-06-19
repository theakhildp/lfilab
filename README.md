# LFI/RFI Lab

- Self-contained PHP/Apache Docker lab with 8 file inclusion and directory traversal challenges.

## Quick Start
- Clone the repo
- This lab now has two services (the main app + an RFI payload host for Challenge 5), so use `docker-compose`. Run the below command inside the repo:
```bash
docker compose up --build
# → http://localhost:9091
```
    - `docker run` alone will only start the main app — Challenge 5 needs the bundled `rfi-host` container too.

---

## Challenges

| # | Title                      | Category                    | Difficulty |
|---|-----------------------------|------------------------------|------------|
| 1 | Basic LFI                   | Local File Inclusion         | Easy       |
| 2 | LFI + Extension Append      | Local File Inclusion         | Easy       |
| 3 | Directory Listing           | Directory Traversal          | Easy       |
| 4 | Blacklist Bypass            | Local File Inclusion         | Medium     |
| 5 | RFI Protocol Bypass         | Remote File Inclusion        | Medium     |
| 6 | php://filter Wrapper        | PHP Wrappers                 | Medium     |
| 7 | Log Poisoning via LFI       | Log Poisoning                | Hard       |
| 8 | data:// & php://input       | PHP Wrappers                 | Hard       |

- Each challenge has an in-app hint. Submit the flag you find in the UI to track progress and unlock writeups.

**Note on file discovery:** 
Target filenames are intentionally not always given outright —
this mirrors real LFI testing where you fuzz, read leaked source, or parse error messages
to find what to target, rather than being told. See `wordlists/lfi-targets.txt` for a
starter fuzz list, and check each challenge's hint for the specific discovery technique
in play (source disclosure chains, verbose error leaks, or wordlist fuzzing).

---
## Stack

PHP 8.1, Apache 2, with intentionally vulnerable configuration (`allow_url_include=On`, `allow_url_fopen=On`, `display_errors=On`, directory listing enabled on specific paths). A second lightweight container (`rfi-host`) serves the Challenge 5 RFI payload over FTP, so the lab is fully self-contained — no external attacker infrastructure required. All challenges are solvable with `curl`.
