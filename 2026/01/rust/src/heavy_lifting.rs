use std::env;
use std::io::BufReader;
use std::io::prelude::*;
use std::fs::File;
use std::collections::HashMap;

pub fn heavy_lifting(sort_ascending: bool) -> u64 {
    let args: Vec<String> = env::args().collect();

    if args.len() < 2 {
        panic!("Missing file path parameter!");
    }

    let file_path = &args[1];

    // Open file
    let f = File::open(file_path).expect("Failed to open file");

    // Read whole file into list of lines
    let lines = BufReader::new(f).lines();

    // Create map for storing counts for each number
    let mut counts: HashMap<u64, u32> = HashMap::new();

    // Iterate over each line
    for l in lines {
        // Unwrap Result to get line contents as String
        let s: String = l.unwrap();

        // Convert string to 32bit unsigned integer (or bailout if invalid number)
        let id: u64 = s.parse().expect(&format!("Invalid number '{}'", s)[..]);

        // Read existing count from the 'counts' map for this 'id'
        let count = counts.get(&id).copied().unwrap_or(0) + 1;

        // Update the count for this 'id'
        counts.insert(id, count);
    }

    // Bailout if there's less elements than 3
    if counts.len() < 3 {
        panic!("There must be at least 3 different numbers!");
    }

    // Convert hashmap to vector
    let mut counts = Vec::from_iter(counts.iter());

    if sort_ascending == true {
        // sort the vector in ascending order
        counts.sort_by(|a, b| a.1.cmp(b.1));
    } else {
        // sort the vector in descending order
        counts.sort_by(|a, b| b.1.cmp(a.1));
    }

    // multiply 3 first elements and return it
    counts[0].0 * counts[1].0 * counts[2].0
}