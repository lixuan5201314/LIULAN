import os

def save_file_names_to_txt(output_filename="file_names.txt"):
    # 获取当前脚本所在的文件夹路径
    current_directory = os.path.dirname(os.path.abspath(__file__))
    
    file_names = []
    
    # 遍历当前文件夹中的所有条目
    for entry in os.listdir(current_directory):
        full_path = os.path.join(current_directory, entry)
        
        # 确保只获取文件（排除子文件夹），并且不把输出的 txt 文件本身算进去
        if os.path.isfile(full_path) and entry != output_filename:
            file_names.append(entry)
            
    # 将获取到的文件名写入到 txt 文件中
    with open(output_filename, "w", encoding="utf-8") as f:
        for name in file_names:
            f.write(name + "\n")
            
    print(f"成功！已将 {len(file_names)} 个文件的名字保存到 {output_filename}")

if __name__ == "__main__":
    save_file_names_to_txt()
