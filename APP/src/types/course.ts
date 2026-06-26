import type { Activity } from './activity';

export interface Course {
  id: number;
  code: string;
  name: string;
  average: number;
  activities: Activity[];
}
