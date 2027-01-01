<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1788 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = (namespace\__loadF64($l1 + 568));
F722::run($l0, (($l2 < (0.01))) ? (0.0) : $l2);
namespace\f98($l0, 1094314, 3);
$t2 = namespace\__loadI32((((namespace\__loadI328U($l1 + 611)) << (2 & 31)) & 0xFFFFFFFF) + 1225032);
namespace\f98($l0, $t2, 4);
$t4 = namespace\__loadI32((((namespace\__loadI328U($l1 + 612)) << (2 & 31)) & 0xFFFFFFFF) + 1244816);
namespace\f98($l0, $t4, 4);
$l3 = (namespace\__loadI64((($l1 + 552) & 0xFFFFFFFF)));
if ((($l3 === 0))) { goto B15; }
namespace\f99($l0, 91);
$l4 = 0;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l3 === $l4))) { goto B23; }
if ((($l4 === 0))) { goto B28; }
namespace\f99($l0, 32);
B28:
$t10 = namespace\__loadF64((((namespace\__loadI32($l1 + 544)) + $l5) & 0xFFFFFFFF));
F722::run($l0, $t10);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l5 = ($l5 + 8) & 0xFFFFFFFF;
continue 1;
}
B23:
namespace\f98($l0, 1093485, 2);
$t11 = namespace\__loadF64($l1 + 576);
F722::run($l0, $t11);
namespace\f98($l0, 1095193, 3);
B15:
}
}
