/*
 * @crmleaf/esi-calculator - a re-export, not a reimplementation.
 *
 * The arithmetic lives once, in @crmleaf/payroll-js, so a slab change cannot
 * land in one package and miss another. This package exists so a project that
 * only wants ESI Calculator can install only ESI Calculator and still get the
 * identical function it would have got from the suite.
 */

export { esi, esi as calculate, Money } from '@crmleaf/payroll-js';

export { esi as default } from '@crmleaf/payroll-js';
