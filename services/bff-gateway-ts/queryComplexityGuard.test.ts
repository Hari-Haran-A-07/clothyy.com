import { describe, it, expect } from 'vitest';
import { QueryComplexityGuard, type QueryFieldNode } from './queryComplexityGuard';

describe('QueryComplexityGuard', () => {
  const guard = new QueryComplexityGuard({ maxDepth: 3, maxCost: 40 });

  it('permits lightweight lookbook queries within depth and cost budgets', () => {
    const query: QueryFieldNode[] = [
      {
        name: 'lookbook',
        children: [
          { name: 'title' },
          { name: 'atelierProvenance' },
        ],
      },
    ];

    const result = guard.evaluate(query);
    expect(result.allowed).toBe(true);
    expect(result.maxObservedDepth).toBe(2);
    expect(result.totalCost).toBeLessThanOrEqual(40);
  });

  it('blocks deeply nested circular relationship queries', () => {
    const deepQuery: QueryFieldNode[] = [
      {
        name: 'catalog',
        children: [
          {
            name: 'garments',
            children: [
              {
                name: 'atelier',
                children: [{ name: 'artisans' }],
              },
            ],
          },
        ],
      },
    ];

    const result = guard.evaluate(deepQuery);
    expect(result.allowed).toBe(false);
    expect(result.maxObservedDepth).toBe(4);
    expect(result.violationReason).toContain('exceeds maximum allowed depth');
  });

  it('blocks queries whose list multiplier exceeds complexity cost budget', () => {
    const costlyQuery: QueryFieldNode[] = [
      {
        name: 'collections',
        multiplier: 15,
        children: [{ name: 'lookbookMedia3D' }],
      },
    ];

    const result = guard.evaluate(costlyQuery);
    expect(result.allowed).toBe(false);
    expect(result.totalCost).toBeGreaterThan(40);
    expect(result.violationReason).toContain('exceeds budget');
  });
});
