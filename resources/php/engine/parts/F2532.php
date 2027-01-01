<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2532 {
public static function run($l0, $l1, $l2) {
if ((($l2 === 0))) { goto B2; }
if (((($l1 & 255) === 2))) { goto B1; }
B2:
$l2 = $l1 & 255;
$t2 = namespace\__loadI32((($l2 << (2 & 31)) & 0xFFFFFFFF) + 1239488);
$t3 = namespace\__loadI64((($l2 << (3 & 31)) & 0xFFFFFFFF) + 1239464);
namespace\f98($l0, $t2, $t3);
return;
B1:
F450::run($l0, 1245960, $l2);
namespace\f99($l0, 93);
}
}
