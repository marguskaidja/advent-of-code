use std::cmp;
use crate::read_file::read_file_in_first_arg_as_lines;

pub fn read_grid() -> Vec<Vec<bool>> {
    let mut grid: Vec<Vec<bool>> = Vec::new();

    let mut y: usize = 0;

    for l in read_file_in_first_arg_as_lines() {
        let mut x: usize = 0;
        let ln_str = l.unwrap();
        let mut ln_vec: Vec<bool> = Vec::new();

        ln_vec.resize(ln_str.len(), false);

        grid.push(ln_vec);

        for ch in ln_str.as_bytes() {
            if *ch == '#' as u8 {
                grid[y][x] = true;
            }

            x+=1;
        }
        y+=1;
    }

    grid
}

pub fn scan_straight_squares_from_this_pos(grid: &Vec<Vec<bool>>, y: usize, x: usize) -> usize {
    let mut count = 0;
    let n = cmp::min(grid.len() - y, grid.len() - x);

    for i in (1..n) {
        if grid[y][x + i] && grid[y + i][x + i] && grid[y + i][x] {
            count += 1;
        }
    }

    count
}

#[inline]
fn is_square_corner(grid: &Vec<Vec<bool>>, y: i32, x: i32) -> bool {
    let glen = grid.len() as i32;

    if  y >= 0 && x >= 0 && y < glen && x < glen {
        return grid[y as usize][x as usize];
    }

    false
}

pub fn scan_rotated_squares_from_this_pos(grid: &Vec<Vec<bool>>, y: usize, x: usize) -> usize {
    let mut count = 0;
    let glen = grid.len() as i32;
    let n = glen - y as i32;

    for i in (2..n) {
        let mut top_right_y: i32 = y as i32 + 1;
        let mut top_right_x: i32 = x as i32 + i - 1;

        let mut bottom_right_y: i32 = y as i32 + i;
        let mut bottom_right_x: i32 = x as i32 + i - 2;

        let mut bottom_left_y: i32 = y as i32 + i - 1;
        let mut bottom_left_x: i32 = x as i32 - 1;
        // test rotated squares
        for j in (1..i) {
            if bottom_left_x < 0 {
                break;
            }

            if  is_square_corner(grid, top_right_y, top_right_x) &&
                is_square_corner(grid, bottom_right_y, bottom_right_x) &&
                is_square_corner(grid, bottom_left_y, bottom_left_x) {
                count += 1;
            }

            top_right_y+=1;
            top_right_x-=1;

            bottom_right_x-=2;

            bottom_left_y-=1;
            bottom_left_x-=1;
        }
    }

    count
}