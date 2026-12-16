/**
 * Query Complexity and Selection Depth Guard for BFF Graph/Catalog Endpoints.
 * Prevents deep circular expansion and costly nested relation fan-out across client tiers.
 */
export interface QueryFieldNode {
  name: string;
  multiplier?: number;
  children?: QueryFieldNode[];
}

export interface ComplexityBudgetConfig {
  maxDepth: number;
  maxCost: number;
  fieldWeights?: Record<string, number>;
}

export interface ComplexityEvaluation {
  allowed: boolean;
  totalCost: number;
  maxObservedDepth: number;
  violationReason?: string;
}

export class QueryComplexityGuard {
  private readonly maxDepth: number;
  private readonly maxCost: number;
  private readonly fieldWeights: Record<string, number>;

  constructor(config: ComplexityBudgetConfig) {
    this.maxDepth = config.maxDepth;
    this.maxCost = config.maxCost;
    this.fieldWeights = config.fieldWeights ?? {
      atelierProvenance: 4,
      auctionBids: 6,
      lookbookMedia3D: 8,
      stylistRecommendations: 5,
    };
  }

  evaluate(nodes: QueryFieldNode[]): ComplexityEvaluation {
    let maxObservedDepth = 0;

    const computeCost = (items: QueryFieldNode[], depth: number): number => {
      if (items.length === 0) return 0;
      if (depth > maxObservedDepth) {
        maxObservedDepth = depth;
      }

      let layerCost = 0;
      for (const node of items) {
        const baseWeight = this.fieldWeights[node.name] ?? 1;
        const multiplier = Math.max(1, node.multiplier ?? 1);
        const childCost = node.children ? computeCost(node.children, depth + 1) : 0;
        layerCost += baseWeight + multiplier * childCost;
      }
      return layerCost;
    };

    const totalCost = computeCost(nodes, 1);

    if (maxObservedDepth > this.maxDepth) {
      return {
        allowed: false,
        totalCost,
        maxObservedDepth,
        violationReason: `Query depth ${maxObservedDepth} exceeds maximum allowed depth ${this.maxDepth}`,
      };
    }

    if (totalCost > this.maxCost) {
      return {
        allowed: false,
        totalCost,
        maxObservedDepth,
        violationReason: `Query complexity cost ${totalCost} exceeds budget ${this.maxCost}`,
      };
    }

    return {
      allowed: true,
      totalCost,
      maxObservedDepth,
    };
  }
}
