import os
import time
import json
import zlib
from collections import Counter
from math import log2

# Load input data
with open("input_data.txt", "rb") as f:
    data = f.read()

original_size = len(data)

# Start compression
start_comp = time.time()
compressed_data = zlib.compress(data)
end_comp = time.time()
compression_time = end_comp - start_comp

# Save compressed file
compressed_file_path = "compressed_data.bin"
with open(compressed_file_path, "wb") as f:
    f.write(compressed_data)

compressed_size = len(compressed_data)
compression_ratio = original_size / compressed_size if compressed_size != 0 else 0

# Estimate entropy (Shannon entropy)
counts = Counter(data)
entropy = -sum((freq / original_size) * log2(freq / original_size) for freq in counts.values())

# Decompression time
start_decomp = time.time()
_ = zlib.decompress(compressed_data)
end_decomp = time.time()
decompression_time = end_decomp - start_decomp

# Output results as JSON
output = {
    "original_size": original_size,
    "compressed_size": compressed_size,
    "compression_ratio": compression_ratio,
    "entropy": entropy,
    "compression_time": compression_time,
    "decompression_time": decompression_time,
    "output_file": compressed_file_path
}

print(json.dumps(output))
