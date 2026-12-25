// Matches SharePlatform::linksFor() in PHP
export interface ShareLink {
    key: string;
    label: string;
    href: string;
    needsCopiedLink: boolean;
}

export interface ShareData {
    url: string;
    links: ShareLink[];
}
