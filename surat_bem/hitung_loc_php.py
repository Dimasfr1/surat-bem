import os
import re

folder_project = "."

total_files = 0
total_lines = 0
blank_lines = 0
comment_lines = 0
code_lines = 0

in_block_comment = False

for root, dirs, files in os.walk(folder_project):
    for file in files:
        if file.endswith(".php"):
            total_files += 1
            path = os.path.join(root, file)

            with open(path, "r", encoding="utf-8", errors="ignore") as f:
                for line in f:
                    total_lines += 1
                    stripped = line.strip()

                    if stripped == "":
                        blank_lines += 1
                        continue

                    if in_block_comment:
                        comment_lines += 1
                        if "*/" in stripped:
                            in_block_comment = False
                        continue

                    if stripped.startswith("/*"):
                        comment_lines += 1
                        if "*/" not in stripped:
                            in_block_comment = True
                        continue

                    if stripped.startswith("//") or stripped.startswith("#"):
                        comment_lines += 1
                        continue

                    code_lines += 1

print("Jumlah file PHP      :", total_files)
print("Total baris          :", total_lines)
print("Baris kosong         :", blank_lines)
print("Baris komentar       :", comment_lines)
print("LOC kode aktif       :", code_lines)