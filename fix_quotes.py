import re

filepath = 'c:/Users/ramad/CV_GRAM_MULIA/laravel/resources/views/home.blade.php'

with open(filepath, 'r', encoding='utf-8') as f:
    content = f.read()

# Replace double quotes back to escaped single quotes inside the JS string
bad_str = 'class="block mt-2 pt-2 border-t border-gray-200 text-xs text-gray-500"'
good_str = "class=\\'block mt-2 pt-2 border-t border-gray-200 text-xs text-gray-500\\'"
content = content.replace(bad_str, good_str)

bad_str2 = 'class="text-blue-700"'
good_str2 = "class=\\'text-blue-700\\'"
content = content.replace(bad_str2, good_str2)

with open(filepath, 'w', encoding='utf-8') as f:
    f.write(content)

print("Fixed HTML attribute quotes.")
