<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2160 {
public static function run($l0, $l1, $l2) {
if ((($l1 !== 223))) { goto B0; }
namespace\f99($l0, 83);
namespace\f99($l0, 83);
return;
B0:
if (((($l2 & 1) === 0))) { goto B7; }
if ((($l1 !== 105))) { goto B7; }
F1033::run($l0, 304);
return;
B7:
$l2 = (F1035::run($l1));
if ((($l1 < 128))) { goto B18; }
if ((($l2 === $l1))) { goto B17; }
B18:
F1033::run($l0, $l2);
return;
B17:
$l1 = (F2161::run($l1, 1));
if ((($l1 > 1114111))) { goto B28; }
if ((((($l1 + 4294909952) & 0xFFFFFFFF) < 4294965248))) { goto B27; }
B28:
F51::run(1707986656, 17);
namespace\__trap();
B27:
F1033::run($l0, $l1);
}
}
