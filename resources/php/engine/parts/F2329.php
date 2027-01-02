<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2329 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 176) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 4294967295;
$t0 = namespace\__loadI64($l0 + 2352);
$l4 = (namespace\__loadI32((($l1 + 96) & 0xFFFFFFFF)));
if ((!(($l4 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B11; }
$l3 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2344)) + ((($l4 * 88) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 84));
B11:
$l4 = ($l0 + 2192) & 0xFFFFFFFF;
$l5 = (namespace\__loadI64($l0 + 2696));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B22; }
F2668::run($l2, $l1, $l4);
$t7 = namespace\__loadI32($l0 + 1584);
$t8 = namespace\__loadI64($l0 + 1592);
F756::run(($l2 + 32) & 0xFFFFFFFF, $l1, $l2, $t7, $t8, $l4);
$l6 = (namespace\__loadI32($l0 + 2688));
$l3 = (($l3 * 104) & 0xFFFFFFFF);
$l7 = ($l6 + $l3) & 0xFFFFFFFF;
namespace\__storeF64($l2 + 40, (namespace\__loadF64($l7 + 8)));
namespace\__storeF64($l2 + 32, (namespace\__loadF64($l7)));
if ((((namespace\__loadI64($l0 + 2704)) !== 0))) { goto B39; }
namespace\__store24($l2 + 136, 0, $l5, $l6);
F757::run(($l2 + 136) & 0xFFFFFFFF, $l5, $l5, 2142364387);
$l6 = (namespace\__loadI32($l2 + 136));
$l5 = (namespace\__loadI64($l2 + 144));
namespace\__store24($l0 + 2688, (namespace\__loadI64($l2 + 152)), $l5, $l6);
B39:
namespace\__copy($__bloodpdfEngineM, ($l6 + $l3) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF, 64);
B22:
$l5 = (namespace\__loadI64($l0 + 4848));
if ((($l5 === 0))) { goto B61; }
$l3 = (namespace\__loadI32($l0 + 4840));
if ((((namespace\__loadI64($l0 + 4856)) !== 0))) { goto B68; }
namespace\__store24($l2 + 136, 0, $l5, $l3);
F1201::run(($l2 + 136) & 0xFFFFFFFF, $l5, $l5, 2142364387);
$l3 = (namespace\__loadI32($l2 + 136));
$l8 = (namespace\__loadI64($l2 + 144));
namespace\__store24($l0 + 4840, (namespace\__loadI64($l2 + 152)), $l8, $l3);
B68:
$t25 = namespace\__loadI64($l0 + 1592);
$l6 = (namespace\__loadI32((($l1 + 84) & 0xFFFFFFFF)));
if ((!(($l6 ^ \PHP_INT_MIN) < ($t25 ^ \PHP_INT_MIN)))) { goto B60; }
$l3 = ($l3 + (namespace\__mul32((($l5 & 0xFFFFFFFF)), 192))) & 0xFFFFFFFF;
$l9 = ($l3 + 4294967104) & 0xFFFFFFFF;
$l7 = 0;
if (((namespace\__loadI328U((((namespace\__loadI32($l0 + 1584)) + ((($l6 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3062)))) { goto B95; }
F2668::run(($l2 + 104) & 0xFFFFFFFF, $l1, $l4);
$l7 = 1;
B95:
namespace\__storeI328($l2 + 96, $l7);
$t31 = namespace\__loadI32($l0 + 2840);
$l5 = (namespace\__loadI64($l0 + 2848));
F1490::run(($l2 + 136) & 0xFFFFFFFF, $l1, ($l2 + 96) & 0xFFFFFFFF, ($l0 + 1328) & 0xFFFFFFFF, $l4, (($l5 === 0)) ? 1299584 : $t31, $l5);
F600::run($l9, $l1, ($l2 + 136) & 0xFFFFFFFF, 0.0, 0.0, $l0);
$l10 = (F2435::run($l6, $l0));
$t34 = namespace\__loadF64($l1 + 168);
namespace\__storeF64((($l3 + 4294967272) & 0xFFFFFFFF), $t34);
$t35 = namespace\__loadF64($l1 + 176);
namespace\__storeF64((($l3 + 4294967280) & 0xFFFFFFFF), $t35);
$t36 = namespace\__loadF64($l1 + 8);
$t37 = namespace\__loadF64($l1 + 24);
namespace\__storeF64((($l3 + 4294967264) & 0xFFFFFFFF), ($t36 - $l10) + $t37);
B61:
$__bloodpdfEngineG0 = ($l2 + 176) & 0xFFFFFFFF;
return;
B60:
namespace\f48(1379365159, 2);
namespace\__trap();
}
}
