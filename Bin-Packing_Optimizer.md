# Bin Packing Optimizer

Six C++ algorithms that pack items of different sizes into the fewest fixed-capacity bins, compared on speed and solution quality.

## The problem

Given `n` items and bins of capacity `C`, place every item without overfilling a bin, using as few bins as possible. The number of possible assignments grows extremely fast, so checking them all only works for very small inputs.

## Algorithms

**Greedy (fast, not guaranteed optimal)**
- LRSF
- Big Items First
- Small First Big Last

**Exact (always optimal, slower)**
- **Brute force:** tries every assignment of items to bins
- **Backtracking:** abandons an assignment as soon as a bin goes over capacity
- **Branch and bound:** also skips any branch that cannot beat the best solution found so far

## Results

### Search tree nodes visited (exact algorithms)

| Items | Brute force | Backtracking | Branch and bound |
|---|---|---|---|
| 4 | 341 | 143 | 26 |
| 5 | 3,906 | 1,935 | 57 |
| 6 | 55,987 | 16,732 | 127 |
| 7 | 960,800 | 132,019 | 3,151 |
| 9 | Timeout | Timeout | 52,183 |
| 11 | Timeout | Timeout | 2,008,808 |

At 7 items, branch and bound visits 99.7% fewer nodes than brute force.

### Largest input solved within 10 seconds

| Algorithm | Items |
|---|---|
| Brute force | 8 |
| Backtracking | 8 |
| Branch and bound | 11 |
| Greedy 1 | 26,000 |
| Greedy 2 | 22,000 |
| Greedy 3 | 47,000 |

Results depend on the computer and the randomly generated inputs.
[FINAL-PROJECT.md](https://github.com/user-attachments/files/36753476/FINAL-PROJECT.md)
