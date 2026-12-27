<?php
function user_can_access_site(PDO $pdo, string $siteId, string $userId, string $userEmail): bool
{
    $stmt = $pdo->prepare(
        'SELECT 1
         FROM sites s
         WHERE s.id = ?
           AND (
               s.owner_id = ?
               OR EXISTS (
                   SELECT 1
                   FROM site_access sa
                   WHERE sa.site_id = s.id
                     AND sa.shared_with_email = ?
               )
           )
         LIMIT 1'
    );
    $stmt->execute([$siteId, $userId, $userEmail]);

    return $stmt->fetchColumn() !== false;
}

function user_can_access_comment(
    PDO $pdo,
    string $commentId,
    string $userId,
    string $userEmail,
    bool $authorOnly = false
): bool {
    $sql = 'SELECT 1
            FROM comments c
            JOIN sites s ON s.id = c.site_id
            WHERE c.id = ?
              AND (
                  s.owner_id = ?
                  OR EXISTS (
                      SELECT 1
                      FROM site_access sa
                      WHERE sa.site_id = s.id
                        AND sa.shared_with_email = ?
                  )
              )';
    $params = [$commentId, $userId, $userEmail];

    if ($authorOnly) {
        $sql .= ' AND c.author_id = ?';
        $params[] = $userId;
    }

    $stmt = $pdo->prepare($sql . ' LIMIT 1');
    $stmt->execute($params);

    return $stmt->fetchColumn() !== false;
}