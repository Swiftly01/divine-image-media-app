import { Share2 } from 'lucide-react';
import { useRef, useState } from 'react';
import { Button } from '@/components/ui/button';
import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle, DialogTrigger } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { useClipboard } from '@/hooks/use-clipboard';
import type { ShareData } from '@/types/share';

interface ShareDialogProps {
    title: string;
    share: ShareData;
    className?: string;
}

export function ShareDialog({ title, share, className }: ShareDialogProps) {
    const [, copy] = useClipboard();
    const [status, setStatus] = useState('');
    const inputRef = useRef<HTMLInputElement>(null);

    const copyLink = async () => {
        let copied = await copy(share.url);

        // Fallback for non-HTTPS pages where the clipboard API is unavailable
        if (!copied) {
            inputRef.current?.select();
            copied = document.execCommand('copy');
        }

        setStatus(copied ? 'Link copied' : 'Press Ctrl+C to copy the link');
    };

    return (
        // Clear the old message each time the dialog opens or closes
        <Dialog onOpenChange={() => setStatus('')}>
            <DialogTrigger asChild>
                <button type="button" aria-label="Share" className={className}>
                    <Share2 className="size-4" />
                </button>
            </DialogTrigger>

            <DialogContent>
                <DialogHeader>
                    <DialogTitle>Share this article</DialogTitle>
                    <DialogDescription className="break-words">{title}</DialogDescription>
                </DialogHeader>

                <div className="grid grid-cols-2 gap-2">
                    {share.links.map((link) => (
                        <Button key={link.key} variant="outline" asChild>
                            <a
                                href={link.href}
                                target="_blank"
                                rel="noopener noreferrer"
                                onClick={link.needsCopiedLink ? copyLink : undefined}
                            >
                                {link.label}
                            </a>
                        </Button>
                    ))}
                </div>

                <p className="text-xs text-muted-foreground">
                    Instagram: the link is copied for you, so paste it into a message or a story link sticker.
                </p>

                <div className="flex gap-2">
                    <Input ref={inputRef} value={share.url} readOnly aria-label="Article link" />
                    <Button type="button" onClick={copyLink}>
                        Copy link
                    </Button>
                </div>

                <p aria-live="polite" className="min-h-5 text-sm">
                    {status}
                </p>
            </DialogContent>
        </Dialog>
    );
}
