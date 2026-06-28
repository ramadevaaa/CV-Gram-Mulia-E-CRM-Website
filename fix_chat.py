import re

filepath = 'c:/Users/ramad/CV_GRAM_MULIA/laravel/resources/views/home.blade.php'

with open(filepath, 'r', encoding='utf-8') as f:
    content = f.read()

# Fix the  issue
content = content.replace('this.(() => {', 'this.(() => {')

# Fix the single quote escaping issue
old_text = "text: faq.a + '<br><br><span class='block mt-2 pt-2 border-t border-gray-200 text-xs text-gray-500'>Untuk bantuan lebih lanjut, hubungi WA kami: <br><strong class='text-blue-700'>' + this.waNumber + '</strong></span>'"
new_text = "text: faq.a + '<br><br><span class=\"block mt-2 pt-2 border-t border-gray-200 text-xs text-gray-500\">Untuk bantuan lebih lanjut, hubungi WA kami: <br><strong class=\"text-blue-700\">' + this.waNumber + '</strong></span>'"

content = content.replace(old_text, new_text)

with open(filepath, 'w', encoding='utf-8') as f:
    f.write(content)

print("Fixed chat script errors.")
