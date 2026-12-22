use std::fs::File;
use std::env;
use std::io::BufReader;
use std::io::Lines;
use std::io::Bytes;
use std::io::prelude::*;

fn open_file_in_first_arg() -> File {
    let args: Vec<String> = env::args().collect();

    if args.len() < 2 {
        panic!("Missing file path parameter!");
    }

    let file_path = &args[1];

    // Open file and return it
    File::open(file_path).expect("Failed to open file")
}

pub fn read_file_in_first_arg_as_bytes() -> Vec<u8> {
    let mut f = open_file_in_first_arg();
    let mut bytes: Vec<u8> = Vec::new();

    // Return iterator over the bytes in file
    f.read_to_end(&mut bytes).expect("Failed to read file");

    return bytes;
}

pub fn read_file_in_first_arg_as_lines() -> Lines<BufReader<File>> {
    let f = open_file_in_first_arg();

    // Return iterator over the lines in file
    BufReader::new(f).lines()
}